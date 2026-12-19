(function(angular, $, _) {
  "use strict";

  // "Send Receipt via WhatsApp": counts what would be sent, skipped and failed
  // (WhatsAppReceipt.check), and on Yes starts the run in the background
  // (WhatsAppReceipt.start) and opens its page.
  angular.module('crmWhatsAppReceipt').controller('crmWhatsAppReceiptTask', function($scope, crmApi4, searchTaskBaseTrait) {
    const ts = $scope.ts = CRM.ts('civiglific');
    const ctrl = angular.extend(this, $scope.model, searchTaskBaseTrait);
    // Result codes in the order the groups list them.
    const order = ['not_completed', 'already_sent', 'has_email', 'no_phone', 'invalid_phone', 'glific_rejected', 'no_receipt_number', 'busy', 'error', 'not_reached'];

    ctrl.testMode = !!(CRM.crmWhatsAppReceipt && CRM.crmWhatsAppReceipt.testMode);
    ctrl.state = 'checking';
    ctrl.toSend = 0;
    ctrl.groups = {skipped: {count: 0, reasons: []}, failed: {count: 0, reasons: []}};

    crmApi4('WhatsAppReceipt', 'check', {contributionIds: ctrl.ids}).then(function(rows) {
      const reasons = {};
      _.each(rows, function(row) {
        if (row.outcome === 'send') {
          ctrl.toSend++;
          return;
        }
        ctrl.groups[row.outcome].count++;
        reasons[row.result] = reasons[row.result] || {outcome: row.outcome, text: row.reason_text, count: 0};
        reasons[row.result].count++;
      });
      _.each(order, function(code) {
        if (reasons[code]) {
          ctrl.groups[reasons[code].outcome].reasons.push(reasons[code]);
        }
      });
      ctrl.state = 'confirm';
    }, function(failure) {
      ctrl.state = 'error';
      ctrl.error = failure.error_message || ts('The selected contributions could not be checked.');
    });

    ctrl.yesText = function() {
      return ts('Yes, send %count receipt', {plural: 'Yes, send %count receipts', count: ctrl.toSend});
    };

    ctrl.send = function() {
      ctrl.state = 'starting';
      // Every selected contribution goes in the run: each is checked again just
      // before its receipt is sent, so the summary lists every skip.
      crmApi4('WhatsAppReceipt', 'start', {contributionIds: ctrl.ids}).then(function(result) {
        window.location.href = result[0].url;
      }, function(failure) {
        ctrl.state = 'confirm';
        CRM.alert(_.escape(failure.error_message || ''), ts('Sending not started'), 'error');
      });
    };
  });
})(angular, CRM.$, CRM._);
