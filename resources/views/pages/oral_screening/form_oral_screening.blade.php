<div class="row">
  <div class="col-md-12">
    <div class="card" style="margin-top: 30px;">
      <div class="card-header-custom">
        ORAL SCREENING
        <button type="button" data-riwayat_pasien_id="{{$riwayatId->id}}" data-log_type="{{$riwayatId->log_type}}" class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
          <i class="icon-action-redo"> Rujukan</i>
        </button>
      </div>
      <div class="card-body">
        <form id="form-oral-secreening-{{$riwayatId->id}}" method="POST" action="{{ url('oralScreening/update') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input type="hidden" name="log_id" value="{{$riwayatId->log_id}}">
          <div class="row">
            <div class="col-12">
              <div class="row">
                <div class="col-md-6 col-12">
                  <div class="form-group form-inline">
                    <label class="col-form-label" style="text-align: left;">Element Gigi</label>
                    <select id="element_gigi-{{$riwayatId->id}}" name="element_gigi" class="form-group input-full required select2" style="width: 100%;">
                      <option value="11">11</option>
                      <option value="12">12</option>
                      <option value="13">13</option>
                      <option value="14">14</option>
                      <option value="15">15</option>
                      <option value="16">16</option>
                      <option value="17">17</option>
                      <option value="18">18</option>

                      <option value="21">21</option>
                      <option value="22">22</option>
                      <option value="23">23</option>
                      <option value="24">24</option>
                      <option value="25">25</option>
                      <option value="26">26</option>
                      <option value="27">27</option>
                      <option value="28">28</option>

                      <option value="31">31</option>
                      <option value="32">32</option>
                      <option value="33">33</option>
                      <option value="34">34</option>
                      <option value="35">35</option>
                      <option value="36">36</option>
                      <option value="37">37</option>
                      <option value="38">38</option>

                      <option value="41">41</option>
                      <option value="42">42</option>
                      <option value="43">43</option>
                      <option value="44">44</option>
                      <option value="45">45</option>
                      <option value="46">46</option>
                      <option value="47">47</option>
                      <option value="48">48</option>

                      <option value="51">51</option>
                      <option value="52">52</option>
                      <option value="53">53</option>
                      <option value="54">54</option>
                      <option value="55">55</option>

                      <option value="61">61</option>
                      <option value="62">62</option>
                      <option value="63">63</option>
                      <option value="64">64</option>
                      <option value="65">65</option>

                      <option value="71">71</option>
                      <option value="72">72</option>
                      <option value="73">73</option>
                      <option value="74">74</option>
                      <option value="75">75</option>

                      <option value="81">81</option>
                      <option value="82">82</option>
                      <option value="83">83</option>
                      <option value="84">84</option>
                      <option value="85">85</option>
                    </select>
                  </div>
                  <div class="form-group form-inline">
                      <label class="col-form-label" style="text-align: left;">Sisi Gigi</label>
                      <select id="sisi_gigi-{{$riwayatId->id}}" name="sisi_gigi" class="form-group input-full required select2" style="width: 100%;">
                        @foreach($sisi_gigi as $sisi_gigi)
                        <option value="{{ $sisi_gigi->nm }}">{{ $sisi_gigi->nm }}</option>
                        @endforeach
                      </select>
                    </div>
                </div>
                <div class="col-md-6 col-12">
                  <div class="form-group form-inline">
                    <label class="col-form-label" style="text-align: left;">Diagnosa</label>
                    <select id="diagnosa_gigi-{{$riwayatId->id}}" name="diagnosa_gigi" class="form-group input-full required select2" style="width: 100%;">
                        @foreach($diagnosa as $diagnosa)
                        <option value="{{ $diagnosa->nama_diagnosis }}">{{ $diagnosa->nama_diagnosis }}</option>
                        @endforeach
                    </select>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-form-label" style="text-align: left;">Tindakan</label>
                    <select id="tindakan-{{$riwayatId->id}}" name="tindakan" class="form-group input-full required select2" style="width: 100%;">
                        @foreach($tindakan as $tindakan)
                        <option value="{{ $tindakan->nama_terapi }}">{{ $tindakan->nama_terapi }}</option>
                        @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-12 row">
                <button type="button" class="btn btn-sm btn-default" onclick="addItemIntoTable({{$riwayatId->id}});">Tambah</button>
              </div>
              <div class="dropdown-divider"></div>
              <div class="table-responsive">
                <table id="tabel-data-{{$riwayatId->id}}" class="display table table-striped" width="100%">
                  <thead>
                    <tr>
                      <th style="vertical-align: middle;">Element Gigi</th>
                      <th style="vertical-align: middle;">Sisi Gigi</th>
                      <th style="vertical-align: middle;">Diagnosa Gigi</th>
                      <th style="vertical-align: middle;">Tindakan</th>
                      <th style="text-align: center; vertical-align: middle; width: 50px;"><i class="icon-grid"></i></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($information as $information)
                      <tr>
                        <td>
                          <input type="hidden" name="element[]" class="form-control input-sm" value="{{ $information->element }}">
                          <input type="hidden" name="sisi[]" class="form-control input-sm" value="{{ $information->sisi }}">
                          <input type="hidden" name="diagnosa[]" class="form-control input-sm" value="{{ $information->diagnosa }}">
                          <input type="hidden" name="tindakan[]" class="form-control input-sm" value="{{ $information->tindakan }}">
                          {{ $information->element }}
                        </td>
                        <td>{{ $information->sisi }}</td>
                        <td>{{ $information->diagnosa }}</td>
                        <td>{{ $information->tindakan }}</td>
                        <td style="text-align: center;">
                          <button id="btn-hapus" type="button" class="btn btn-danger btn-xs btn-round" onclick="hapus_row_oral_screening(this, 'tabel-data-{{$riwayatId->id}}');">
                            <i class="icon-trash"></i>
                          </button>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group form-inline">
                <div class="btn-group" style="margin-top: 20px;">
                  <button type="button" class="btn btn-lg btn-warning">Batal</button>
                  <button type="button" class="btn btn-lg btn-success" onclick="submit_form('form-oral-secreening-{{$riwayatId->id}}');">Simpan</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function addItemIntoTable(riwayatId) {
    var action  =   "hapus_row_oral_screening(this, 'tabel-data-" + riwayatId + "')";
    var tambah 	=   '<tr>' + 
                      '<td>' + 
                        '<input type="hidden" name="element[]" class="form-control input-sm" value="'   + $('#element_gigi-' + riwayatId).val()  + '">' + 
                        '<input type="hidden" name="sisi[]" class="form-control input-sm" value="'      + $('#sisi_gigi-' + riwayatId).val()     + '">' +
                        '<input type="hidden" name="diagnosa[]" class="form-control input-sm" value="'  + $('#diagnosa_gigi-' + riwayatId).val() + '">' +
                        '<input type="hidden" name="tindakan[]" class="form-control input-sm" value="'  + $('#tindakan-' + riwayatId).val() + '">' +
                        $('#element_gigi-' + riwayatId).val() +
                      '</td>'+
                      '<td>' + 
                        $('#sisi_gigi-' + riwayatId).val() + 
                      '</td>'+
                      '<td>' + 
                        $('#diagnosa_gigi-' + riwayatId).val() + 
                      '</td>'+
                      '<td>' + 
                        $('#tindakan-' + riwayatId).val() + 
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button id="btn-hapus" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                          '<i class="icon-trash"></i>'+		
                        '</button>'+ 
                      '</td>'+
                    '</tr>';
    $('#tabel-data-' + riwayatId).append(tambah);
  }
</script>
