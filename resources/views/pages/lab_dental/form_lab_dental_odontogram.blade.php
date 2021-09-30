
<style>
  .gigi {
    display: inline-block;
    width: 42px;
    text-align: center;
    padding: 10px 6px 10px;
    /*   margin: 0 20px 0; */
  }

  .checkbox-gigi {
    display: block;
    margin: auto;
    zoom: 2.2;
  }
</style>

<div class="col-md-12">
  @if ($type_lab_dental == "odontogram_othododonik")
    <h5 class="text-center mt-1">
      Design Case Care
    </h5>
    <div class="row">
      <div class="col-6">
        <img width="100%" src="{{ asset('/images/othododonik_upper.png') }}" alt="">
      </div>
      <div class="col-6">
        <img width="100%" src="{{ asset('/images/othododonik_lower.png') }}" alt="">
      </div>
    </div>
  @else
    <center>
    <div id="svgselect_id{{$riwayatPasien->id}}" style="width: 610px; height: 230px;"> <!-- background-color:red -->
      <div class="mt-5">
          <div class="row">
            <div class="col-6 d-flex justify-content-end border-bottom border-right">
              <div class="gigi">
                <label for="17">17</label>
                <input type="checkbox" class="checkbox-gigi" id="17">
              </div>
              <div class="gigi">
                <label for="16">16</label>
                <input type="checkbox" class="checkbox-gigi" id="16">
              </div>
              <div class="gigi">
                <label for="15">15</label>
                <input type="checkbox" class="checkbox-gigi" id="15">
              </div>
              <div class="gigi">
                <label for="14">14</label>
                <input type="checkbox" class="checkbox-gigi" id="14">
              </div>
              <div class="gigi">
                <label for="13">13</label>
                <input type="checkbox" class="checkbox-gigi" id="13">
              </div>
              <div class="gigi">
                <label for="12">12</label>
                <input type="checkbox" class="checkbox-gigi" id="12">
              </div>
              <div class="gigi">
                <label for="11">11</label>
                <input type="checkbox" class="checkbox-gigi" id="11">
              </div>
            </div>
            <div class="col-6 d-flex justify-content-start border-left border-bottom">
              <div class="gigi">
                <label for="21">21</label>
                <input type="checkbox" class="checkbox-gigi" id="21">
              </div>
              <div class="gigi">
                <label for="22">22</label>
                <input type="checkbox" class="checkbox-gigi" id="22">
              </div>
              <div class="gigi">
                <label for="23">23</label>
                <input type="checkbox" class="checkbox-gigi" id="23">
              </div>
              <div class="gigi">
                <label for="24">24</label>
                <input type="checkbox" class="checkbox-gigi" id="24">
              </div>
              <div class="gigi">
                <label for="25">25</label>
                <input type="checkbox" class="checkbox-gigi" id="25">
              </div>
              <div class="gigi">
                <label for="26">26</label>
                <input type="checkbox" class="checkbox-gigi" id="26">
              </div>
              <div class="gigi">
                <label for="27">27</label>
                <input type="checkbox" class="checkbox-gigi" id="27">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-6 d-flex justify-content-end border-top border-right">
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="47">
                <label for="47">47</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="46">
                <label for="46">46</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="45">
                <label for="45">45</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="44">
                <label for="44">44</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="43">
                <label for="43">43</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="42">
                <label for="42">42</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="41">
                <label for="41">41</label>
              </div>
            </div>
            <div class="col-6 d-flex justify-content-start border-top border-left">
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="31">
                <label for="31">31</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="32">
                <label for="32">32</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="33">
                <label for="33">33</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="34">
                <label for="34">34</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="35">
                <label for="35">35</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="36">
                <label for="36">36</label>
              </div>
              <div class="gigi">
                <input type="checkbox" class="checkbox-gigi" id="37">
                <label for="37">37</label>
              </div>
            </div>
          </div>
      </div>
    </div>
    </center>
  @endif

</div style="margin-bottom: 20px;">
<div class="col-12">
  @if($type_lab_dental == "odontogram_lepasan_sebagian")
    <div class="col-md-12 form-group form-inline form-check">
      <label class="col-md-4 col-form-label" style="text-align: left;">Keterangan</label>
      <div class="col-md-8">
        <textarea id="keterangan_odontogram" name="keterangan_odontogram" rows="3" class="form-control input-full" placeholder="Keterangan"></textarea>
        <div class="mt-2">
          <label class="form-check-label float-left col-12 row">
            <input type="checkbox" id="set_up_only" name="set_up_only" class="form-check-input">
          <span class="form-check-sign">Set up only</span>
          </label>
          <label class="form-check-label float-left col-12 row">
            <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign">Finish</span>
          </label>
        </div>
      </div>
    </div>
  @elseif($type_lab_dental == "odontogram_cekat")
    <div class="col-md-12 form-group form-inline form-check">
      <label class="col-md-4 col-form-label" style="text-align: left;">Pontic design</label>
      <div class="col-md-8">
        <label class="form-check-label float-left">
          <input type="checkbox" id="set_up_only" name="set_up_only" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/doctor_male.png') }}" alt="Gambar gigi"></span>
        </label>
        <label class="form-check-label float-left">
          <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/doctor_male.png') }}" alt="Gambar gigi"></span>
        </label>
        <label class="form-check-label float-left">
          <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/doctor_male.png') }}" alt="Gambar gigi"></span>
        </label>
        <label class="form-check-label float-left">
          <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/doctor_male.png') }}" alt="Gambar gigi"></span>
        </label>
      </div>
    </div>
    <div class="col-md-12 form-group form-inline form-check mt-2">
      <label class="col-md-4 col-form-label" style="text-align: left;">Porcelain design</label>
      <div class="col-md-8">
        <div class="mb-2">
          Porcelain shoulder
        </div>
        <label class="form-check-label float-left">
          <input type="checkbox" id="set_up_only" name="set_up_only" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/productimg/product1.jpeg') }}" alt="Gambar gigi"></span>
        </label>
        <label class="form-check-label float-left">
          <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/productimg/product2.jpeg') }}" alt="Gambar gigi"></span>
        </label>
        <label class="form-check-label float-left">
          <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/productimg/product3.jpeg') }}" alt="Gambar gigi"></span>
        </label>
        <label class="form-check-label float-left">
          <input type="checkbox" id="finish" name="finish" class="form-check-input">
          <span class="form-check-sign"><img width="43px" src="{{ asset('atlantis/img/productimg/product4.jpeg') }}" alt="Gambar gigi"></span>
        </label>
      </div>
    </div>
  @elseif ($type_lab_dental == "odontogram_othododonik")
    <div class="row justify-content-around">
      <div class="col-5">
        <textarea id="keterangan_othododonik_upper" name="keterangan_othododonik_upper" rows="3" class="form-control input-full" placeholder="Color"></textarea>
      </div>
      <div class="col-5">
        <textarea id="keterangan_othododonik_lower" name="keterangan_othododonik_lower" rows="3" class="form-control input-full" placeholder="Color"></textarea>
      </div>
    </div>
  @endif
  <div class="dropdown-divider"></div>
</div>

@if ($type_lab_dental != "odontogram_othododonik")
  <div class="col-md-12">
    <div class="form-group"> 
      <div class="col-md-12">
        <!-- <input type="file"> -->
        <div class="table-responsive">
          <table id="tabel-data-odontogram-lab-dental-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
            <thead>
              <th style="text-align: left; width: 200px;">Element - Lokasi</th>
              <th style="text-align: left;">Keterangan</th>
              <!-- @if ($riwayatPasien->log_type<>"Oral Screening")
                <th style="text-align: left;">Terapi</th>
              @endif -->
              <th style="text-align: center; width: 70px;">Action</th>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endif

<script>
  function hapusRowGigi{{$riwayatPasien->id}}(element, tableName) {
    let i = element.parentNode.parentNode.rowIndex;
    let checkboxGigi = $(`#${element.dataset.gigiId}`).prop('checked', false);
    // checkboxGigi.removeAttribute('checked');
    document.getElementById(tableName).deleteRow(i);
  }

  $('.checkbox-gigi').change( event => {
    console.log(event.target.checked)
    if (event.target.checked) {
      let action  =   "hapusRowGigi{{$riwayatPasien->id}}(this, 'tabel-data-odontogram-lab-dental-{{$riwayatPasien->id}}')";
      let tambah 	=   '<tr>' + 
                        '<td style="text-align: center; vertical-align: middle !important;">' + 
                          '<input type="hidden" name="gigi_nomor[]" value="'+ event.target.id +'">'+ 
                          event.target.id +
                        '</td>'+
                        '<td><input class="form-control input-full" name="keterangan_gigi[]" rows="2" placeholder="Keterangan"></td>'+
                        '<td style="text-align: center; vertical-align: middle !important;">'+
                          '<button id="deleteGigi' + event.target.id + '" data-gigi-id="' + event.target.id + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="'+ action +';">' +
                            '<i class="icon-trash"></i>'+		
                          '</button>'+ 
                        '</td>'+
                      '</tr>';
      $('#tabel-data-odontogram-lab-dental-{{$riwayatPasien->id}}').append(tambah);
    } else {
      let el = document.getElementById(`deleteGigi${event.target.id}`)
      hapusRowGigi{{$riwayatPasien->id}}(el, 'tabel-data-odontogram-lab-dental-{{$riwayatPasien->id}}');
    }
  })
</script>