<form id="form_cppt_nutrisionis" method="POST" action="/logRekamMedisCppt">
  @csrf
  <div class="col-12">
    <input type="hidden" name="cppt_id" value="">
    <input type="hidden" name="log_rekam_medis_id" value="{{ $detail->id ?? '' }}">
    <input type="hidden" name="log_pendaftaran_id" value="{{ $detail->log_pendaftaran_id ?? '' }}">
    <input type="hidden" name="dokter_id" value="">
    <input type="hidden" name="tipe" value="CPPT ADIME Nutrisionis">
    <div class="form-group row">
      <label for="cppt_assessment" class="col-md-4 col-12 col-form-label">Assessment</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_assessment" name="cppt_assessment">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_diagnosis" class="col-md-4 col-12 col-form-label">Diagnosis</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_diagnosis" name="cppt_diagnosis">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_intervensi" class="col-md-4 col-12 col-form-label">Intervensi</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_intervensi" name="cppt_intervensi">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_monitoring_evaluasi" class="col-md-4 col-12 col-form-label">Monitoring dan Evaluasi</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_monitoring_evaluasi" name="cppt_monitoring_evaluasi">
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
