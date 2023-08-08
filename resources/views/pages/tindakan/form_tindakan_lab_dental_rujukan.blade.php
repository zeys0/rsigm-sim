<div class="col-12" style="padding: 0px 30px;">
  <div class="table-responsive">
    <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
      <thead>
        <th class="text-center" style="width: 50px;">
          <i class="icon-grid"></i>
        </th>
        <th>Tanggal</th>
        <th>Nama Tindakan</th>
        <th class="text-right">Lab Dental Cost</th>
        <th>Tindakan Tambahan</th>
        <th class="text-right">Sub Total</th>
      </thead>
      <tbody>
        @foreach ($logRekamMedis->rujukan_ke->riwayat_pasien_asal->pendaftaran->logTindakan as $tindakan)
          <!-- Menampilkan hanya tindakan yang khusus Lab Dental saja
          Filter by LabCost > 0 -->
          @if($tindakan->lab_cost>0)
          <tr>
            <td class="text-center" style="width: 20px;">
              <button type="button" class="btn btn-xs btn-grey" onclick="showModalTindakanTambahan('{{ $tindakan->id }}');"><i class="fas fa-edit"></i></button>
            </td>
            <td>{{ $tindakan->created_at }}</td>
            <td>{{ $tindakan->nama_tindakan }}</td>
            <td class="text-right">{{ number_format($tindakan->lab_cost) }}</td>
            <td>
              @foreach($tindakan->tindakan_dental as $tindakanDental)
                {{ $tindakanDental->nama_tindakan }} ~ {{ $tindakanDental->total_tarif }} <br>
              @endforeach
            </td>
            <td class="text-right">{{ number_format($tindakan->lab_cost) }}</td>
          </tr>
          @endif
        @endforeach
      </tbody>
    </table>
  </div>
  <span style="position: absolute; font-size: 10px; right: 20px; bottom: -8px; color: #ebebeb;">Tindakan Lab Dental</span>
</div>

<div class="modal" id="modal-tindakan-tambahan">
  <div class="modal-dialog">
      <div class="modal-content">
          <div id="header-modal" class="modal-header">
              <h4 class="modal-title" id="modal-title">Tambahan Tindakan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>
          <div class="modal-body">
            <div class="col-12">
              <input type="hidden" id="id_tindakan" name="id_tindakan" value=""/>
              <div class="form-group form-inline" id="list-tindakan-tambahan">
                <!-- <div class="input-group mb-2" style="display: flex;">
                  <div class="input-group-prepend">
                    <button class="btn btn-default btn-border" type="button" onclick="addTindakanTambahan();" style="height: 42px;">
                      <i class="fas fa-plus"></i>
                    </button>
                    <button class="btn btn-default btn-border" type="button" style="height: 42px;" onclick="$(this).parent('div').parent('div').remove(); hitungTindakanTambahan();">
                      <i class="fas fa-minus text-danger"></i>
                    </button>
                  </div>
                  <div style="flex-grow: 3; flex-basis: 5em; margin-left: 5px;">
                    <input type="text" name="nama_tindakan_tambahan[]" class="form-control input-full" placeholder="Nama Tindakan Tambahan"/>
                  </div>
                  <div style="flex-grow: 2; flex-basis: 5em; margin-left: 5px;">
                    <input type="text" name="biaya_tindakan_tambahan[]" class="form-control input-full text-right" placeholder="biaya" value="0" onkeyup="hitungTindakanTambahan();"/>
                  </div>
                </div> -->
              </div>
              <div class="form-group text-right" style="border-top: solid 2px #e5e5e5;">
                <span id="total_biaya_tindakan_tambahan" class="text-right" style="width: 100%; font-size: 18px; font-weight: bold;"> 0</span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
            <button type="button" class="btn btn-primary" onclick="simpanTindakanTambahan();">Tambahkan</button>
          </div>
      </div>
  </div>
</div>

<script>
  function showModalTindakanTambahan(idTindakan) {
    $.ajax({
      type:     'ajax',
      method:   'GET',
      url:      '{{ action("TindakanController@getTindakanLabDental") }}',
      data: {
        'id_tindakan' : idTindakan
      },
      async:    true,
      dataType: 'json',
      success:  function(response){
        $('#id_tindakan').val(idTindakan);
        $('#list-tindakan-tambahan').html('');
        if (response.data.length===0) {
          addTindakanTambahan();
        } else {
          for (let countTindakanTambahan = 0; countTindakanTambahan < response.data.length; countTindakanTambahan++) {
            addTindakanTambahan(response.data[countTindakanTambahan].nama_tindakan, response.data[countTindakanTambahan].total_tarif);
          }
        }
        $('#modal-tindakan-tambahan').modal('show');
      },
      error: function(){
        swal("Error", "", "error");
      }
    });
  };

  function hitungTindakanTambahan() {
    var biaya     = document.getElementsByName("biaya_tindakan_tambahan[]");
    var totalBiaya= 0;
    for (let countBiaya = 0; countBiaya < biaya.length; countBiaya++) {
      totalBiaya = totalBiaya + numeral(biaya[countBiaya].value).value();
    }
    document.getElementById('total_biaya_tindakan_tambahan').innerHTML = numeral(totalBiaya).format();
  };

  function addTindakanTambahan(nama = '', biaya = '0') {
    var tindakanList =  '<div class="input-group mb-2" style="display: flex;">' +
                          '<div class="input-group-prepend">' +
                            '<button class="btn btn-default btn-border" type="button" onclick="addTindakanTambahan();" style="height: 42px;">' +
                              '<i class="fas fa-plus"></i>' +
                            '</button>' +
                            '<button class="btn btn-default btn-border" type="button" style="height: 42px;" onclick="$(this).parent(\'div\').parent(\'div\').remove(); hitungTindakanTambahan();">' +
                              '<i class="fas fa-minus text-danger"></i>' +
                            '</button>' +
                          '</div>' +
                          '<div style="flex-grow: 3; flex-basis: 5em; margin-left: 5px;">' +
                            '<input type="text" name="nama_tindakan_tambahan[]" class="form-control input-full" placeholder="Nama Tindakan Tambahan" value="' + nama + '"/>' +
                          '</div>' +
                          '<div style="flex-grow: 2; flex-basis: 5em; margin-left: 5px;">' +
                            '<input type="text" name="biaya_tindakan_tambahan[]" class="form-control input-full rupiah" placeholder="biaya" onkeyup="hitungTindakanTambahan();" value="' + biaya + '"/>' +
                          '</div>' +
                        '</div>';
    $('#list-tindakan-tambahan').append(tindakanList);
    hitungTindakanTambahan();
  };

  function simpanTindakanTambahan() {
    $('#form-rekam-medis').attr('action', '{{ action("TindakanController@insertTindakanLabDental") }}');
    $('#form-rekam-medis').ajaxForm({
      success: 	function(response){
        if(response.status==true){
          // $('#form-tindakan-tambahan')[0].reset();
          // $('#modal-detail').modal('hide');
          $('#overlay').hide();
          swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            }).then((Confirm) => {
              location.reload();
            });
        }else{
          swal(
            response.message,
            '',
            'error'
          );
          $('#overlay').hide();
        }
      },
      error: function(response){
        swal(
          response.message,
          '',
          'error'
        );
        $('#overlay').hide();
      }
    }).submit();
  }
</script>
