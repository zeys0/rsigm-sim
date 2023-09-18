<page backbottom="7mm" backtop="49mm" >
  <page_header>
      <table cellpadding="0" cellspacing="0">
          <tr>
              <td style="width: 430px; text-align: right;">
                  <img src="assets/img/logo.png" style="width: 75px; margin-bottom: 10px;">
              </td>
              <td style="width: 630px;">
                  <table>
                      <tr>
                          <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                      </tr>
                      <tr>
                          <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
                      </tr>
                      <tr>
                          <td style="text-align: center; width: 630px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                      </tr>
                      <tr>
                          <td style="text-align: center; width: 630px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
                      </tr>
                  </table>
              </td>
          </tr>
      </table>
      <table>
        <tr>
            <tr>
              <td style="width: 335px"></td>
              <td style="width: 660px; border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: center; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
          </tr>
        </tr>
      </table>
      <table cellpadding="0" cellspacing="0" style=" margin-top: 5px;">
          <tr>
              <td style="padding: 5px; font-size: 14px; font-weight: bold; width: 1400px; text-align: center;">Laporan Lab Dental</td>
          </tr>
          <tr>
              <td style="padding: 5px; font-size: 12px; font-weight: bold; width: 630px;">
                  Periode {{ $data->tanggal_awal }} s.d {{ $data->tanggal_akhir }}
              </td>
          </tr>
      </table>
  </page_header>
  <page_footer>
      <table>
          <tr>
              <td>
                  <p>Dicetak tanggal: {{ $data->printDate }}, Oleh:  {{ $data->printedBy }}</p>
              </td>
              <td style="width: 300px;"></td>
              <td>
                  <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
              </td>
          </tr>
      </table>
  </page_footer>
  <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
      <tr>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;">
              No
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:150px; background: #ddd;">
              Dokter
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:150px; background: #ddd;">
              Pasien
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:180px; background: #ddd;">
              Prosesing
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
              Keterangan
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:50px; background: #ddd;">
              Vita
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              Elemen Gigi
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              RM
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              Masuk
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              Jadi
          </td>
          <td
              style="padding: 5px; text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;">
              Indikator Mutu
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              Harga
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              Harga
          </td>
          <td
              style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; background: #ddd;">
              Harga
          </td>
      </tr>
      @foreach($data->report as $detail)
      <tr>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; padding: 5px;">
              {{$loop->iteration}}
          </td>
          <td style="text-align: left; vertical-align: middle; border: 1px solid black; width:150px; padding: 5px;">
              {{ $detail->dokter_perujuk }}
          </td>
          <td style="text-align: left; vertical-align: middle; border: 1px solid black; width:150px; padding: 5px;">
              {{ $detail->nama_pasien}}
          </td>
          <td style="text-align: left; vertical-align: middle; border: 1px solid black; width:180px; padding: 5px;">
              {{ $detail->prosesing }}</td>
          <td style="text-align: left; vertical-align: middle; border: 1px solid black; width:100px; padding: 5px;">
              {{ $detail->keterangan }}</td>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:50px; padding: 5px;">
              {{ $detail->vita }}
          </td>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
              {{ $detail->elemen_gigi }}
          </td>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
            {{ $detail->no_rm }}
          </td>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
            {{ $detail->masuk }}
          </td>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
            {{ $detail->jadi}}
          </td>
          <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:30px; padding: 5px;">
            @if($detail->indikator_mutu_checklist)
            <img src="images/check.png" alt="Checked">
            @endif
          </td>
          <td style="text-align: right; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
            {{ number_format($detail->total_lab_cost) }}
          </td>
          <td style="text-align: right; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
            {{ number_format($detail->total_biaya_tambahan) }}
          </td>
          <td style="text-align: right; vertical-align: middle; border: 1px solid black; width:75px; padding: 5px;">
            {{ number_format($detail->total_biaya_lab_dental) }}
          </td>
      </tr>
      @endforeach
  </table>
</page>

