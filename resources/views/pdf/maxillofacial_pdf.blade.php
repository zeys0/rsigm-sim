<table cellpadding="1" cellspacing="2">
  <tr>
    <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 176mm;" colspan="3">
      MAXILLOFACIAL
    </td>
  </tr>
  <tr>
    <td style="vertical-align: top; text-align: center;" colspan="3">
      @if (!empty($data->maxillofacialImage))
        <img src="{{ $data->maxillofacialImage }}" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 150mm;">
      @else
        <img src="images/maxillofacial.png" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 125mm;">
      @endif
    </td>
  </tr>
</table>
