<table style="margin-bottom: 10px;">
  <tr>
    <td colspan="5">
      <img src="images/assessment_nyeri.jpeg" alt="" style="width: 176mm;">
    </td>
  </tr>
  <tr>
    <td></td>
    <td>
      <div style="text-align: center;">
        @if(($information['assessment_nyeri'] ?? '') == 'Nyeri Ringan')
          <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
        @else
          <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
        @endif
      </div>
    </td>
    <td>
      <div style="text-align: center;">
        @if(($information['assessment_nyeri'] ?? '') == 'Nyeri Sedang')
          <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
        @else
          <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
        @endif
      </div>
    </td>
    <td>
      <div style="text-align: center;">
        @if(($information['assessment_nyeri'] ?? '') == 'Nyeri Berat')
          <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
        @else
          <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
        @endif
      </div>
    </td>
    <td></td>
  </tr>
  <tr>
    <td style="text-align: center; vertical-align: top; width: 20mm;">0: Tidak Nyeri</td>
    <td style="text-align: center; vertical-align: top; width: 25mm;">1-3: Nyeri Ringan</td>
    <td style="text-align: center; vertical-align: top; width: 40mm;">4-6: Nyeri Sedang</td>
    <td style="text-align: center; vertical-align: top; width: 40mm;">7-10: Nyeri Berat</td>
    <td style="text-align: center; vertical-align: top; width: 5mm;"></td>
  </tr>
</table>
