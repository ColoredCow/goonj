{* A WhatsApp receipt run (screens 3 and 4), or the runs still kept. *}
<div class="crm-container crm-whatsapp-receipt-run">
{if $testMode}
  <div class="messages status no-popup">
    <i class="crm-i fa-flask" role="img" aria-hidden="true"></i>
    {ts}This site sends WhatsApp messages only to the numbers set for testing. Receipts for other numbers are marked sent, but nothing is sent.{/ts}
  </div>
{/if}
{if $run}
  <p class="wr-meta">
    {ts 1=$run.started_by|escape 2=$run.started|crmDate}Started by <b>%1</b> on %2{/ts}
    {if $run.finished && $run.ended}<span class="wr-sep">&middot;</span>{ts 1=$run.ended|crmDate}Finished %1{/ts}{/if}
    <span class="wr-sep">&middot;</span>{ts 1=$run.total}%1 contributions selected{/ts}
  </p>
  {if !$run.finished}
    <div class="messages status no-popup wr-progress-box">
      <p><i class="crm-i fa-info-circle" role="img" aria-hidden="true"></i> <strong>{ts}Still sending.{/ts}</strong> {ts 1=$run.done 2=$run.total}%1 of %2 contributions done (sent, skipped or failed). Refresh this page to update.{/ts}</p>
      <div class="wr-progress"><div class="wr-bar" style="width: {$percent}%"></div></div>
      <p>{ts}You can close this page and keep working. Sending carries on without it, and your other tabs aren't slowed.{/ts}</p>
    </div>
  {/if}
  <div class="wr-tiles">
    <div class="wr-tile wr-sent"><div class="wr-k"><i class="crm-i fa-check-circle" role="img" aria-hidden="true"></i> {ts}Sent{/ts}</div><div class="wr-v">{$run.counts.sent}</div></div>
    <div class="wr-tile wr-skipped"><div class="wr-k"><i class="crm-i fa-minus-circle" role="img" aria-hidden="true"></i> {ts}Skipped{/ts}</div><div class="wr-v">{$run.counts.skipped}</div></div>
    <div class="wr-tile wr-failed"><div class="wr-k"><i class="crm-i fa-exclamation-circle" role="img" aria-hidden="true"></i> {ts}Failed{/ts}</div><div class="wr-v">{$run.counts.failed}</div></div>
  </div>
  {if !$run.finished}
    <p class="description">{ts}Each skipped and failed contribution is listed here, with its reason, when sending finishes.{/ts}</p>
  {else}
    <p class="description">{ts}Sent means WhatsApp accepted the message. It doesn't confirm that the donor received or read it.{/ts}</p>
    {if $run.details_cut}
      <p class="description">{ts}Some reasons are cut short here. The full reason is in the CRM's log.{/ts}</p>
    {/if}
    {if $failedRows}
      <h3 class="wr-group"><i class="crm-i fa-exclamation-circle wr-mk-failed" role="img" aria-hidden="true"></i> {ts 1=$run.counts.failed}Failed (%1){/ts}</h3>
      <p class="description wr-group-sub">{ts}Meant to go and didn't. Fix what the reason says, then send again. Their <em>Is WhatsApp Message Send</em> stays No, so they show in <em>Contributions whose contacts have no email</em> once the donor has a phone number.{/ts}</p>
      {include file="CRM/Civiglific/Page/WhatsAppReceiptRunRows.tpl" rows=$failedRows}
    {/if}
    {if $skippedRows}
      <h3 class="wr-group"><i class="crm-i fa-minus-circle wr-mk-skipped" role="img" aria-hidden="true"></i> {ts 1=$run.counts.skipped}Skipped (%1){/ts}</h3>
      <p class="description wr-group-sub">{ts}Not sent in this run. Nothing to do.{/ts}</p>
      {include file="CRM/Civiglific/Page/WhatsAppReceiptRunRows.tpl" rows=$skippedRows}
    {/if}
  {/if}
{else}
  {if $notKept}
    <div class="messages status no-popup">
      <i class="crm-i fa-info-circle" role="img" aria-hidden="true"></i>
      {ts}This run's summary is no longer kept. Summaries are kept for one week.{/ts}
    </div>
  {/if}
  {if $runs}
    <p>{ts count=$runs|@count plural='%count results'}%count result{/ts}</p>
    <table class="selector row-highlight">
      <thead><tr>
        <th>{ts}Started{/ts}</th><th>{ts}Started by{/ts}</th><th class="right">{ts}Contributions{/ts}</th>
        <th class="right">{ts}Sent{/ts}</th><th class="right">{ts}Skipped{/ts}</th><th class="right">{ts}Failed{/ts}</th>
        <th>{ts}Status{/ts}</th><th></th>
      </tr></thead>
      <tbody>
      {foreach from=$runs item=r}
        <tr class="{cycle values="odd-row,even-row"}">
          <td>{$r.started|crmDate}</td>
          <td>{if $r.started_by_id}<a href="{crmURL p='civicrm/contact/view' q="reset=1&cid=`$r.started_by_id`"}">{$r.started_by|escape}</a>{/if}</td>
          <td class="right">{$r.total}</td>
          <td class="right">{$r.counts.sent}</td>
          <td class="right">{$r.counts.skipped}</td>
          <td class="right">{$r.counts.failed}</td>
          <td>{if $r.finished}{ts}Finished{/ts}{else}{ts}Still sending{/ts}{/if}</td>
          <td><a href="{crmURL p='civicrm/whatsapp-receipts/run' q="id=`$r.id`"}">{ts}View summary{/ts}</a></td>
        </tr>
      {/foreach}
      </tbody>
    </table>
  {else}
    <p>{ts}No WhatsApp receipt runs in the past week.{/ts}</p>
  {/if}
{/if}
</div>
