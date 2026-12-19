{* The skipped or failed contributions of a WhatsApp receipt run. *}
<table class="selector row-highlight wr-list">
  <thead><tr>
    <th>{ts}Contribution ID{/ts}</th><th>{ts}Receipt No{/ts}</th><th>{ts}Name on Receipt{/ts}</th>
    <th>{ts}Phone number{/ts}</th><th class="right">{ts}Amount{/ts}</th><th>{ts}Reason{/ts}</th>
  </tr></thead>
  <tbody>
  {foreach from=$rows item=row}
    {capture assign=viewUrl}{crmURL p='civicrm/contact/view/contribution' q="reset=1&action=view&id=`$row.id`&cid=`$row.contact_id`"}{/capture}
    <tr class="{cycle values="odd-row,even-row"}">
      <td>{if $row.contact_id}<a href="{$viewUrl}" target="_blank">{$row.id}</a>{else}{$row.id}{/if}</td>
      <td>{if $row.invoice_number && $row.contact_id}<a href="{$viewUrl}" target="_blank">{$row.invoice_number|escape}</a>{/if}</td>
      <td>{$row.display_name|escape}</td>
      <td>{$row.phone|escape}</td>
      <td class="right">{if $row.total_amount !== null}{$row.total_amount|crmMoney:$row.currency}{/if}</td>
      <td>{$row.reason_text|escape}</td>
    </tr>
  {/foreach}
  </tbody>
</table>
