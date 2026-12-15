<?php

namespace CRM\Civiglific;

use GuzzleHttp\Client;

/**
 *
 */
if (!class_exists('CRM\Civiglific\GlificHelper')) {
class GlificHelper {

  /**
   * Seconds of margin before Glific's access token expiry time.
   *
   * A stored access token is treated as expired this early, so it is renewed
   * before it runs out in the middle of a run.
   */
  const ACCESS_TOKEN_EXPIRY_MARGIN = 120;

  /**
   * Access token lifetime used when Glific sends no expiry time (30 minutes).
   */
  const ACCESS_TOKEN_DEFAULT_TTL = 1800;

  /**
   * How long the renewal token is kept (7 days).
   *
   * Glific does not document its lifetime. If it has expired, renewal fails
   * and the CRM logs in again.
   */
  const RENEWAL_TOKEN_TTL = 604800;

  /**
   * Get the Glific API access token using phone and password.
   *
   * Reuses the stored access token until it expires, then renews it with the
   * stored renewal token. Logs in only when no token is stored or the renewal
   * fails.
   *
   * @return string|false Access token or FALSE on failure.
   */
  public static function getToken() {
    $storedToken = self::getStoredToken('access_token');
    if ($storedToken) {
      return $storedToken;
    }

    $renewedToken = self::renewToken();
    if ($renewedToken) {
      return $renewedToken;
    }

    $url = rtrim(CIVICRM_GLIFIC_API_BASE_URL, '/') . '/api/v1/session';

    $data = [
      'user' => [
        'phone' => CIVICRM_GLIFIC_PHONE,
        'password' => CIVICRM_GLIFIC_PASSWORD,
      ],
    ];

    try {
      $client = new Client();
      $response = $client->post($url, [
        'headers' => ['Content-Type' => 'application/json'],
        'json' => $data,
        'http_errors' => FALSE,
      ]);

      $json = json_decode($response->getBody(), TRUE);

      if (!empty($json['data']['access_token'])) {
        self::storeTokens($json['data']);
        \Civi::log()->info('Glific login: new token pair stored');
        return $json['data']['access_token'];
      }
      else {
        \Civi::log()->error('Glific token error:', [
          'error' => 'Invalid response from Glific API',
          'response' => json_encode($json),
        ]);
        return FALSE;
      }
    }
    catch (\Exception $e) {
      \Civi::log()->error('Glific token exception:', [
        'error' => 'Glific token exception',
        'exception' => $e->getMessage(),
      ]);
      return FALSE;
    }
  }

  /**
   * Get a new token pair from Glific with the stored renewal token.
   *
   * @return string|null
   *   The new access token, or NULL when no renewal token is stored or Glific
   *   refuses it.
   */
  public static function renewToken() {
    $renewalToken = self::getStoredToken('renewal_token');
    if (!$renewalToken) {
      return NULL;
    }

    $url = rtrim(CIVICRM_GLIFIC_API_BASE_URL, '/') . '/api/v1/session/renew';

    try {
      $client = new Client();
      $response = $client->post($url, [
        'headers' => [
          'Content-Type' => 'application/json',
          'Authorization' => $renewalToken,
        ],
        'http_errors' => FALSE,
      ]);

      $json = json_decode($response->getBody(), TRUE);

      if (!empty($json['data']['access_token'])) {
        self::storeTokens($json['data']);
        \Civi::log()->info('Glific token renewed: new token pair stored');
        return $json['data']['access_token'];
      }

      \Civi::log()->warning('Glific token renewal failed, logging in again', [
        'status' => $response->getStatusCode(),
        'message' => $json['error']['message'] ?? '',
      ]);
    }
    catch (\Exception $e) {
      \Civi::log()->warning('Glific token renewal exception, logging in again', [
        'exception' => $e->getMessage(),
      ]);
    }

    // Glific deletes a renewal token once it has been used, so a refused one
    // is never valid again.
    self::forgetToken('renewal_token', $renewalToken);
    return NULL;
  }

  /**
   * Drop a stored access token that Glific answered with 401.
   *
   * @param string|false $failedToken
   *   The access token the request was sent with.
   */
  public static function invalidateAccessToken($failedToken) {
    self::forgetToken('access_token', $failedToken);
  }

  /**
   * Store the token pair from a login or renewal, encrypted.
   *
   * @param array $data
   *   The 'data' part of Glific's response: access_token, renewal_token and
   *   token_expiry_time.
   */
  protected static function storeTokens(array $data) {
    $expiresAt = !empty($data['token_expiry_time']) ? strtotime($data['token_expiry_time']) : FALSE;
    if (!$expiresAt) {
      $expiresAt = time() + self::ACCESS_TOKEN_DEFAULT_TTL;
    }

    try {
      self::storeToken('access_token', $data['access_token'], $expiresAt - self::ACCESS_TOKEN_EXPIRY_MARGIN);
      if (!empty($data['renewal_token'])) {
        self::storeToken('renewal_token', $data['renewal_token'], time() + self::RENEWAL_TOKEN_TTL);
      }
    }
    catch (\Exception $e) {
      \Civi::log()->error('Glific token could not be stored', [
        'exception' => $e->getMessage(),
      ]);
    }
  }

  /**
   * Encrypt one token with CiviCRM's CRED key and store it as a setting.
   *
   * Settings live in the civicrm_setting table, which clearing CiviCRM's
   * caches does not touch, and the web and worker servers share it.
   */
  protected static function storeToken($type, $token, $expiresAt) {
    if ($expiresAt <= time()) {
      return;
    }

    \Civi::settings()->set(self::getSettingName($type), [
      'account' => self::getAccountKey(),
      'token' => \Civi::service('crypto.token')->encrypt($token, 'CRED'),
      'expires_at' => $expiresAt,
    ]);
  }

  /**
   * Read and decrypt a stored token.
   *
   * @return string|null
   *   The token, or NULL when none is stored or it has expired.
   */
  protected static function getStoredToken($type) {
    try {
      // Read the database again: the other server may have stored a newer
      // token since this request loaded its settings.
      $stored = \Civi::settings()->loadValues()->get(self::getSettingName($type));
      if (empty($stored['token']) || empty($stored['expires_at']) || $stored['expires_at'] <= time()
        || ($stored['account'] ?? NULL) !== self::getAccountKey()) {
        return NULL;
      }
      return \Civi::service('crypto.token')->decrypt($stored['token']);
    }
    catch (\Exception $e) {
      \Civi::log()->warning('Glific stored token could not be read', [
        'exception' => $e->getMessage(),
      ]);
      return NULL;
    }
  }

  /**
   * Delete a stored token, but only while it is still the given one.
   *
   * The web and worker servers share the stored tokens. If the other one has
   * already stored a newer token, that token is kept.
   */
  protected static function forgetToken($type, $token) {
    if ($token && self::getStoredToken($type) === $token) {
      \Civi::settings()->revert(self::getSettingName($type));
    }
  }

  /**
   * Setting name for one token type.
   */
  protected static function getSettingName($type) {
    return 'civiglific_' . $type;
  }

  /**
   * Identifies the configured Glific account.
   *
   * Stored with each token, so a change of Glific login details never reuses
   * the old account's token.
   */
  protected static function getAccountKey() {
    return md5(CIVICRM_GLIFIC_API_BASE_URL . '|' . CIVICRM_GLIFIC_PHONE);
  }

}

}
