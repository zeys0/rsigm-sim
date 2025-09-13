<form id="form_cppt_dpjp" method="POST" action="/logRekamMedisCppt">
  @csrf
  <div class="col-12">
    <input type="text" name="log_rekam_medis_id" value="{{ $detail->id ?? '' }}">
    <input type="text" name="log_pendaftaran_id" value="{{ $detail->log_pendaftaran_id ?? '' }}">
    <input type="text" name="dokter_id" value="">
    <input type="text" name="tipe" value="CPPT DPJP">
    <div class="form-group row">
      <label for="cppt_subjective" class="col-md-4 col-12 col-form-label">Subjective</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_subjective" name="cppt_subjective" rows="3"></textarea>
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_objective" class="col-md-4 col-12 col-form-label">Objective</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_objective" name="cppt_objective" rows="3"></textarea>
      </div>
    </div>
    <!-- Diganti dengan component ICD10 -->
    <div class="form-group row">
      <label for="cppt_assessment_diagnosa" class="col-md-4 col-12 col-form-label">Assessment/Diagnosa</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_assessment_diagnosa" name="cppt_assessment_diagnosa">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_diagnosa_primer" class="col-md-4 col-12 col-form-label">Diagnosa Primer</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_diagnosa_primer" name="cppt_diagnosa_primer">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_diagnosa_sekunder" class="col-md-4 col-12 col-form-label">Diagnosa Sekunder</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_diagnosa_sekunder" name="cppt_diagnosa_sekunder">
      </div>
    </div>
    <!-- Diganti dengan component ICD9 -->
    <div class="form-group row">
      <label for="nama_pasien" class="col-md-4 col-12 col-form-label">Planning</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="nama_pasien" name="nama_pasien">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_anjuran" class="col-md-4 col-12 col-form-label">Anjuran</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_anjuran" name="cppt_anjuran" rows="3"></textarea>
      </div>
    </div>
    <hr>
    <div class="form-group row">
      <label for="cppt_intruksi_ppa" class="col-md-4 col-12 col-form-label">Intruksi PPA Termasuk Pasca Tindakan</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_intruksi_ppa" name="cppt_intruksi_ppa" rows="3"></textarea>
      </div>
    </div>
  </div>
</form>
