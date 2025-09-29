<form id="form_cppt_perawat" method="POST" action="/logRekamMedisCppt">
  @csrf
  <div class="col-12">
    <input type="hidden" name="cppt_id" value="">
    <input type="hidden" name="log_rekam_medis_id" value="{{ $detail->id ?? '' }}">
    <input type="hidden" name="log_pendaftaran_id" value="{{ $detail->log_pendaftaran_id ?? '' }}">
    <input type="hidden" name="dokter_id" value="">
    <input type="hidden" name="tipe" value="CPPT Perawat">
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
    <div class="form-group row">
      <label for="cppt_diagnosa" class="col-md-4 col-12 col-form-label">Diagnosa</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_diagnosa" name="cppt_diagnosa">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_planning" class="col-md-4 col-12 col-form-label">Planning</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_planning" name="cppt_planning">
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
