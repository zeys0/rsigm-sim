<form class="m-form m-form--label-align-left- m-form--state-" id="form_igd" method="POST" action="{{ url('igd/update') }}">
  <div class="row">
    <div class="col-md-12 col-12">
      <div class="form-group row">
        <label class="col-md-2 col-4 col-form-label">Dokter UGD</label>
        <div class="col-md-4 col-8">
          <input id="igd_id" name="igd_id" type="hidden" value="<?=$dataIgd->id?>">
          <select id="id_dokter" name="id_dokter" class="form-control-sm select2" style="width: 100%">
            <?php 
              if (!empty($dataIgd->dokter)) {
                echo '<option value="' . $dataIgd->dokter->id . '" selected="selected">' . $dataIgd->dokter->nama . '</option>';
              }
            ?>
          </select>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-2 col-4 col-form-label">Tanggal</label>
        <div class="col-md-4 col-8">
          <div class="input-group date">
            <input id="tanggal" name="tanggal" type="text" class="form-control form-control-sm m-input tanggal" value="{{ (!empty($dataIgd->datetime) ? date('d-m-Y', strtotime($dataIgd->datetime)) : date('d-m-Y') ) }}" readonly placeholder="Tanggal"/>
            <div class="input-group-append">
              <span class="input-group-text">
                <i class="la la-calendar-check-o"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-2 col-4 col-form-label">Pukul</label>
        <div class="col-md-4 col-8">
          <div class="input-group timepicker">
            <input id="pukul" name="pukul" class="form-control form-control-sm m-input pukul" value="{{ (!empty($dataIgd->datetime) ? date('H:i:s') : date('H:i:s', strtotime($dataIgd->datetime)) ) }}" readonly placeholder="Pukul" type="text" />
            <div class="input-group-append">
              <span class="input-group-text">
                <i class="la la-clock-o"></i>
              </span>
            </div>
          </div>
        </div>
      </div>

      <ul class="nav nav-tabs  m-tabs-line m-tabs-line--2x m-tabs-line--success" role="tablist">
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link active" data-toggle="tab" href="#m_tabs_6_1" role="tab"><b>1.</b> Identitas</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_2" role="tab"><b>2.</b> Keluhan Utama</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_3" role="tab"><b>3.</b> Riwayat Penyakit</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_4" role="tab"><b>4.</b> Pemeriksaan</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_5" role="tab"><b>5.</b> Skala Nyeri</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_6" role="tab"><b>6.</b> Skala Psikologi</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_7" role="tab"><b>7.</b> Resiko Jatuh</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_8" role="tab"><b>8.</b> Status Lokalis</a>
        </li>
        <li class="nav-item m-tabs__item">
          <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_9" role="tab"><b>9.</b> Evaluasi</a>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane active" id="m_tabs_6_1" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="col-md-6 col-12 float-left">
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Nomor RM</label>
                  <div class="col-md-8 col-12">
                    <input id="pasien_id" name="pasien_id" type="hidden" value="<?=$dataIgd->pasien->id?>">
                    <input id="nomor_rm" name="nomor_rm" class="form-control form-control-sm m-input" type="text" value="<?=$dataIgd->pasien->nomor_rm?>" placeholder="Nomor RM" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Nama Pasien</label>
                  <div class="col-md-8 col-12">
                    <input id="nama" name="nama" class="form-control form-control-sm m-input" type="text" value="<?=$dataIgd->pasien->nama?>" placeholder="Nama Pasien" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Alamat Lengkap</label>
                  <div class="col-md-8 col-12">
                    <textarea id="alamat" name="alamat" class="form-control form-control-sm m-input" rows="6" placeholder="Alamat Lengkap" style="height: 105px;" readonly><?=$dataIgd->pasien->alamat?></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Agama</label>
                  <div class="col-md-8 col-12">
                    <input id="agama" name="agama" class="form-control form-control-sm m-input" type="text" value="<?=$dataIgd->pasien->agama?>" placeholder="Agama" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Golongan Darah</label>
                  <div class="col-md-8 col-12">
                    <div class="m-radio-inline">
                      <label class="m-radio m-radio--disabled">
                        <input id="golongan_darah" name="golongan_darah" type="radio" <?=($dataIgd->pasien->golongan_darah=='A' ? 'checked="checked"' : '') ?> value="A"> A
                        <span></span>
                      </label>
                      <label class="m-radio m-radio--disabled">
                        <input id="golongan_darah" name="golongan_darah" type="radio" <?=($dataIgd->pasien->golongan_darah=='B' ? 'checked="checked"' : '') ?> value="B"> B
                        <span></span>
                      </label>
                      <label class="m-radio m-radio--disabled">
                        <input id="golongan_darah" name="golongan_darah" type="radio" <?=($dataIgd->pasien->golongan_darah=='AB' ? 'checked="checked"' : '') ?> value="AB"> AB
                        <span></span>
                      </label>
                      <label class="m-radio m-radio--disabled">
                        <input id="golongan_darah" name="golongan_darah" type="radio" <?=($dataIgd->pasien->golongan_darah=='O' ? 'checked="checked"' : '') ?> value="O"> O
                        <span></span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Tanggal Lahir</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group date">
                      <input id="tanggal_lahir" name="tanggal_lahir" type="text" class="form-control form-control-sm m-input" value="<?= date('d-m-Y', strtotime($dataIgd->pasien->tanggal_lahir)) ?>" placeholder="Tanggal Lahir" readonly/>
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="la la-calendar-check-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Jenis Kelamin</label>
                  <div class="col-md-8 col-12">
                    <div class="m-radio-inline">
                      <label class="m-radio m-radio--disabled">
                        <input id="kelamin" name="kelamin" type="radio" value="Laki-laki" <?=($dataIgd->pasien->kelamin=='Laki-laki' ? 'checked="checked"' : '') ?>> Laki-laki
                        <span></span>
                      </label>
                      <label class="m-radio m-radio--disabled">
                        <input id="kelamin" name="kelamin" type="radio" value="Perempuan" <?=($dataIgd->pasien->kelamin=='Perempuan' ? 'checked="checked"' : '') ?>> Perempuan
                        <span></span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-12 float-right">
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Status Pernikahan</label>
                  <div class="col-md-8 col-12">
                    <div class="m-radio-inline">
                      <label class="m-radio m-radio--disabled">
                        <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Belum Menikah" <?=($dataIgd->pasien->status_pernikahan=='Belum Menikah' ? 'checked="checked"' : '') ?>> Belum Menikah
                        <span></span>
                      </label>
                      <label class="m-radio m-radio--disabled">
                        <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Sudah Menikah" <?=($dataIgd->pasien->status_pernikahan=='Sudah Menikah' ? 'checked="checked"' : '') ?>> Sudah Menikah
                        <span></span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Pekerjaan</label>
                  <div class="col-md-8 col-12">
                    <input id="pekerjaan" name="pekerjaan" class="form-control form-control-sm m-input" type="text" value="<?=$dataIgd->pasien->pekerjaan?>" placeholder="Pekerjaan" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Telepon</label>
                  <div class="col-md-8 col-12">
                    <input id="telp" name="telp" class="form-control form-control-sm m-input" type="text" value="<?=$dataIgd->pasien->telp?>" placeholder="Telepon" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">KTP</label>
                  <div class="col-md-8 col-12">
                    <div class="m-input-icon m-input-icon--right">
                      <input type="text" id="ktp" name="ktp" class="form-control form-control-sm m-input" placeholder="KTP" value="<?=$dataIgd->pasien->ktp?>" readonly>
                      <span class="m-input-icon__icon m-input-icon__icon--right">
                        <span id="ktp_icon"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">SIM</label>
                  <div class="col-md-8 col-12">
                    <div class="m-input-icon m-input-icon--right">
                      <input type="text" id="sim" name="sim" class="form-control form-control-sm m-input" placeholder="SIM" value="<?=$dataIgd->pasien->sim?>" readonly>
                      <span class="m-input-icon__icon m-input-icon__icon--right">
                        <span id="sim_icon"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Passport</label>
                  <div class="col-md-8 col-12">
                    <div class="m-input-icon m-input-icon--right">
                      <input type="text" id="passport" name="passport" class="form-control form-control-sm m-input" placeholder="Passport" value="<?=$dataIgd->pasien->passport?>" readonly>
                      <span class="m-input-icon__icon m-input-icon__icon--right">
                        <span id="passport_icon"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-4 col-12 col-form-label">Alergi</label>
                  <div class="col-md-8 col-12">
                    <textarea id="alergi" name="alergi" class="form-control form-control-sm m-input" rows="6" placeholder="Alergi" style="height: 105px;" readonly><?=$dataIgd->pasien->alergi?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_2" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="form-group row">
                <label class="col-md-2 col-12 col-form-label">Keluhan Utama</label>
                <div class="col-md-10 col-12">
                  <textarea id="keluhan_utama" name="keluhan_utama" class="form-control form-control-sm m-input" rows="20" placeholder="Keluhan Utama" style="height: 105px;"><?= $dataIgd->keluhan_utama ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_3" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="form-group row">
                <label class="col-md-2 col-12 col-form-label">Riwayat Penyakit</label>
                <div class="col-md-10 col-12">
                  <div class="m-checkbox-list">
                    <label class="m-checkbox">
                      <input id="riwayat_penyakit_tidak_ada" name="riwayat_penyakit_tidak_ada" type="checkbox" <?= ($information->riwayat_penyakit_tidak_ada=='on' ? 'checked="checked"'  : '' ) ?> /> Tidak Ada
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="riwayat_penyakit_hipertensi" name="riwayat_penyakit_hipertensi" type="checkbox" <?= ($information->riwayat_penyakit_hipertensi=='on' ? 'checked="checked"'  : '' ) ?> /> Hipertensi
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="riwayat_penyakit_jantung" name="riwayat_penyakit_jantung" type="checkbox" <?= ($information->riwayat_penyakit_jantung=='on' ? 'checked="checked"'  : '' ) ?> /> Jantung
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="riwayat_penyakit_paruparu" name="riwayat_penyakit_paruparu" type="checkbox" <?= ($information->riwayat_penyakit_paruparu=='on' ? 'checked="checked"'  : '' ) ?> /> Paru-paru
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="riwayat_penyakit_ginjal" name="riwayat_penyakit_ginjal" type="checkbox" <?= ($information->riwayat_penyakit_ginjal=='on' ? 'checked="checked"'  : '' ) ?> /> Ginjal
                      <span></span>
                    </label>
                      <label class="m-checkbox">
                      <input id="riwayat_penyakit_lainnya" name="riwayat_penyakit_lainnya" type="checkbox" <?= ($information->riwayat_penyakit_lainnya=='on' ? 'checked="checked"'  : '' ) ?> /> Lainnya
                      <span></span>
                    </label>
                    <input id="riwayat_penyakit_lainnya_desc" name="riwayat_penyakit_lainnya_desc" class="form-control form-control-sm m-input" type="text" value="<?= $information->riwayat_penyakit_lainnya_desc ?>" placeholder="Lainnya">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_4" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                  <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                      <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                      </span>
                      <h3 class="m-portlet__head-text">
                        UMUM
                      </h3>
                    </div>
                  </div>
                </div>
                <div class="m-portlet__body">
                  <div class="m-section">
                    <div class="row">
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE I - EMEREGENCY</span>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Tensi</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_1_tensi" name="pemeriksaan_umum_1_tensi" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_1_tensi ?>" placeholder="Tensi" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">mmgh</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Nadi</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_1_nadi" name="pemeriksaan_umum_1_nadi" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_1_nadi ?>" placeholder="Nadi" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">RR</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_1_rr" name="pemeriksaan_umum_1_rr" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_1_rr ?>" placeholder="RR" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Suhu</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_1_suhu" name="pemeriksaan_umum_1_suhu" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_1_suhu ?>" placeholder="Suhu" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">&#176C</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE II - URGENTS</span>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Tensi</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_2_tensi" name="pemeriksaan_umum_2_tensi" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_2_tensi ?>" placeholder="Tensi" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">mmgh</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Nadi</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_2_nadi" name="pemeriksaan_umum_2_nadi" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_2_nadi ?>" placeholder="Nadi" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">RR</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_2_rr" name="pemeriksaan_umum_2_rr" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_2_rr ?>" placeholder="RR" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Suhu</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_2_suhu" name="pemeriksaan_umum_2_suhu" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_2_suhu ?>" placeholder="Suhu" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">&#176C</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE III - ROUTINE CARE</span>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Tensi</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_3_tensi" name="pemeriksaan_umum_3_tensi" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_3_tensi ?>" placeholder="Tensi" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">mmgh</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Nadi</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_3_nadi" name="pemeriksaan_umum_3_nadi" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_3_nadi ?>" placeholder="Nadi" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">RR</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_3_rr" name="pemeriksaan_umum_3_rr" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_3_rr ?>" placeholder="RR" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-md-2 col-12 col-form-label">Suhu</label>
                          <div class="col-md-10 col-12">
                            <div class="input-group form-control-sm">
                              <input id="pemeriksaan_umum_3_suhu" name="pemeriksaan_umum_3_suhu" type="text" class="form-control form-control-sm m-input" value="<?= $information->pemeriksaan_umum_3_suhu ?>" placeholder="Suhu" aria-describedby="basic-addon2">
                              <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2" style="width: 80px;">&#176C</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Extra Oral -->
              <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                  <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                      <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                      </span>
                      <h3 class="m-portlet__head-text">
                        EXTRA ORAL
                      </h3>
                    </div>
                  </div>
                </div>
                <div class="m-portlet__body">
                  <div class="m-section">
                    <div class="row">
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE I - EMEREGENCY</span>
                        </div>
                        <div class="m-checkbox-list">
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_1_laserasih_fasial" name="pemeriksaan_extra_oral_1_laserasih_fasial" type="checkbox" <?= ($information->pemeriksaan_extra_oral_1_laserasih_fasial=='on' ? 'checked="checked"'  : '' ) ?> /> Laserasih fasial
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_1_laserasih_pembengkakan" name="pemeriksaan_extra_oral_1_laserasih_pembengkakan" type="checkbox" <?= ($information->pemeriksaan_extra_oral_1_laserasih_pembengkakan=='on' ? 'checked="checked"'  : '' ) ?> /> Pembengkakan
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_1_laserasih_pendarahan" name="pemeriksaan_extra_oral_1_laserasih_pendarahan" type="checkbox" <?= ($information->pemeriksaan_extra_oral_1_laserasih_pendarahan=='on' ? 'checked="checked"'  : '' ) ?> /> Pendarahan
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_1_laserasih_trimus" name="pemeriksaan_extra_oral_1_laserasih_trimus" type="checkbox" <?= ($information->pemeriksaan_extra_oral_1_laserasih_trimus=='on' ? 'checked="checked"'  : '' ) ?> /> Trimus >1 jari
                            <span></span>
                          </label>
                        </div>
                      </div>
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE II - URGENTS</span>
                        </div>
                        <div class="m-checkbox-list">
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_2_laserasih_fasial" name="pemeriksaan_extra_oral_2_laserasih_fasial" type="checkbox" <?= ($information->pemeriksaan_extra_oral_2_laserasih_fasial=='on' ? 'checked="checked"'  : '' ) ?> /> Laserasih fasial
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_2_laserasih_pembengkakan" name="pemeriksaan_extra_oral_2_laserasih_pembengkakan" type="checkbox" <?= ($information->pemeriksaan_extra_oral_2_laserasih_pembengkakan=='on' ? 'checked="checked"'  : '' ) ?> /> Pembengkakan
                            <span></span>
                          </label>
                        </div>
                      </div>
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE III - ROUTINE CARE</span>
                        </div>
                        <div class="m-checkbox-list">
                          <label class="m-checkbox">
                            <input id="pemeriksaan_extra_oral_3_tak" name="pemeriksaan_extra_oral_3_tak" type="checkbox" <?= ($information->pemeriksaan_extra_oral_3_tak=='on' ? 'checked="checked"'  : '' ) ?> /> TAK
                            <span></span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Intra Oral -->
              <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                  <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                      <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                      </span>
                      <h3 class="m-portlet__head-text">
                        INTRA ORAL
                      </h3>
                    </div>
                  </div>
                </div>
                <div class="m-portlet__body">
                  <div class="m-section">
                    <div class="row">
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE I - EMEREGENCY</span>
                        </div>
                        <div class="m-checkbox-list">
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_1_luxasi_gigi" name="pemeriksaan_intra_oral_1_luxasi_gigi" type="checkbox" <?= ($information->pemeriksaan_intra_oral_1_luxasi_gigi=='on' ? 'checked="checked"'  : '' ) ?> /> Luxasi gigi
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_1_pupul_terbuka" name="pemeriksaan_intra_oral_1_pupul_terbuka" type="checkbox" <?= ($information->pemeriksaan_intra_oral_1_pupul_terbuka=='on' ? 'checked="checked"'  : '' ) ?> /> Pupil Terbuka
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_1_pendarahan" name="pemeriksaan_intra_oral_1_pendarahan" type="checkbox" <?= ($information->pemeriksaan_intra_oral_1_pendarahan=='on' ? 'checked="checked"'  : '' ) ?> /> Pendarahan
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_1_trimus" name="pemeriksaan_intra_oral_1_trimus" type="checkbox" <?= ($information->pemeriksaan_intra_oral_1_trimus=='on' ? 'checked="checked"'  : '' ) ?> /> Trimus >1 jari
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_1_lainnya" name="pemeriksaan_intra_oral_1_lainnya" type="checkbox" <?= ($information->pemeriksaan_intra_oral_1_lainnya=='on' ? 'checked="checked"'  : '' ) ?> /> Lain-lainnya
                            <span></span>
                          </label>
                          <input id="pemeriksaan_intra_oral_1_lainnya_desc" name="pemeriksaan_intra_oral_1_lainnya_desc" class="form-control form-control-sm m-input" type="text" value="<?= $information->pemeriksaan_intra_oral_1_lainnya_desc ?>" placeholder="Lain-lainnya">
                        </div>
                      </div>
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE II - URGENTS</span>
                        </div>
                        <div class="m-checkbox-list">
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_2_luxasi_gigi" name="pemeriksaan_intra_oral_2_luxasi_gigi" type="checkbox" <?= ($information->pemeriksaan_intra_oral_2_luxasi_gigi=='on' ? 'checked="checked"'  : '' ) ?> /> Luxasi gigi
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_2_pupil_terbuka" name="pemeriksaan_intra_oral_2_pupil_terbuka" type="checkbox" <?= ($information->pemeriksaan_intra_oral_2_pupil_terbuka=='on' ? 'checked="checked"'  : '' ) ?> /> Pupil Terbuka
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_2_pendarahan" name="pemeriksaan_intra_oral_2_pendarahan" type="checkbox" <?= ($information->pemeriksaan_intra_oral_2_pendarahan=='on' ? 'checked="checked"'  : '' ) ?> /> Pendarahan masiv pas eco
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_2_trauma" name="pemeriksaan_intra_oral_2_trauma" type="checkbox" <?= ($information->pemeriksaan_intra_oral_2_trauma=='on' ? 'checked="checked"'  : '' ) ?> /> Trauma dental mayor
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_2_lainnya" name="pemeriksaan_intra_oral_2_lainnya" type="checkbox" <?= ($information->pemeriksaan_intra_oral_2_lainnya=='on' ? 'checked="checked"'  : '' ) ?> /> Lain-lainnya
                            <span></span>
                          </label>
                          <input id="pemeriksaan_intra_oral_2_lainnya_desc" name="pemeriksaan_intra_oral_2_lainnya_desc" class="form-control form-control-sm m-input" type="text" value="<?= $information->pemeriksaan_intra_oral_2_lainnya_desc ?>" placeholder="Lain-lainnya">
                        </div>
                      </div>
                      <div class="col-md-4 col-12 float-left">
                        <div class="form-group row">
                          <span style="font-weight: bold; padding-left: 14px;">TRIAGE III - ROUTINE CARE</span>
                        </div>
                        <div class="m-checkbox-list">
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_3_karies" name="pemeriksaan_intra_oral_3_karies" type="checkbox" <?= ($information->pemeriksaan_intra_oral_3_karies=='on' ? 'checked="checked"'  : '' ) ?> /> Karies dental dengan nyeri
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_3_trauma" name="pemeriksaan_intra_oral_3_trauma" type="checkbox" <?= ($information->pemeriksaan_intra_oral_3_trauma=='on' ? 'checked="checked"'  : '' ) ?> /> Trauma dental minor
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_3_pendarahan" name="pemeriksaan_intra_oral_3_pendarahan" type="checkbox" <?= ($information->pemeriksaan_intra_oral_3_pendarahan=='on' ? 'checked="checked"'  : '' ) ?> /> Pendarahan post exo
                            <span></span>
                          </label>
                          <label class="m-checkbox">
                            <input id="pemeriksaan_intra_oral_3_lainnya" name="pemeriksaan_intra_oral_3_lainnya" type="checkbox" <?= ($information->pemeriksaan_intra_oral_3_lainnya=='on' ? 'checked="checked"'  : '' ) ?> /> Lain-lainnya
                            <span></span>
                          </label>
                          <input id="pemeriksaan_intra_oral_3_lainnya_desc" name="pemeriksaan_intra_oral_3_lainnya_desc" class="form-control form-control-sm m-input" type="text" value="<?= $information->pemeriksaan_intra_oral_3_lainnya_desc ?>" placeholder="Lain-lainnya">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_5" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-6 col-12">
              <div class="form-group row">
                <label class="col-md-5 col-12 col-form-label">Apakah Pasien Mengalami Nyeri</label>
                <div class="col-md-7 col-12">
                  <div class="m-radio-inline">
                    <label class="m-radio">
                      <input id="skala_nyeri_terasa" name="skala_nyeri_terasa" type="radio" value="Tidak" <?=($information->skala_nyeri_terasa=='Tidak' ? 'checked="checked"' : '') ?> > Tidak
                      <span></span>
                    </label>
                    <label class="m-radio">
                      <input id="skala_nyeri_terasa" name="skala_nyeri_terasa" type="radio" value="Ya" <?=($information->skala_nyeri_terasa=='Ya' ? 'checked="checked"' : '') ?> > Ya
                      <span></span>
                    </label>
                  </div>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-5 col-12 col-form-label">Tingkat Nyeri</label>
                <div class="col-md-2 col-12">
                  <input id="skala_nyeri_angka" name="skala_nyeri_angka" class="form-control form-control-sm m-input" type="text" value="<?= $information->skala_nyeri_angka ?>">
                </div>
                <div class="col-md-5 col-12">
                  <input id="skala_nyeri_desc" name="skala_nyeri_desc" class="form-control form-control-sm m-input" type="text" value="<?= $information->skala_nyeri_desc ?>" placeholder="Tingkat Nyeri" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-5 col-12 col-form-label">Lokasi</label>
                <div class="col-md-7 col-12">
                  <input id="skala_nyeri_lokasi" name="skala_nyeri_lokasi" class="form-control form-control-sm m-input" type="text" value="<?= $information->skala_nyeri_lokasi ?>" placeholder="Lokasi">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-5 col-12 col-form-label">Durasi</label>
                <div class="col-md-7 col-12">
                  <input id="skala_nyeri_durasi" name="skala_nyeri_durasi" class="form-control form-control-sm m-input" type="text" value="<?= $information->skala_nyeri_durasi ?>" placeholder="Durasi">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-5 col-12 col-form-label">Frekuensi</label>
                <div class="col-md-7 col-12">
                  <input id="skala_nyeri_frekuensi" name="skala_nyeri_frekuensi" class="form-control form-control-sm m-input" type="text" value="<?= $information->skala_nyeri_frekuensi ?>" placeholder="Frekuensi">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_6" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="form-group row">
                <label class="col-md-2 col-12 col-form-label">Skala Psikologi</label>
                <div class="col-md-10 col-12">
                  <div class="m-checkbox-list">
                    <label class="m-checkbox">
                      <input id="skala_psikologi_marah" name="skala_psikologi_marah" type="checkbox" <?= ($information->skala_psikologi_marah=='on' ? 'checked="checked"'  : '' ) ?> /> Marah
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_cemas" name="skala_psikologi_cemas" type="checkbox" <?= ($information->skala_psikologi_cemas=='on' ? 'checked="checked"'  : '' ) ?> /> Cemas
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_gelisah" name="skala_psikologi_gelisah" type="checkbox" <?= ($information->skala_psikologi_gelisah=='on' ? 'checked="checked"'  : '' ) ?> /> Gelisah
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_takut" name="skala_psikologi_takut" type="checkbox" <?= ($information->skala_psikologi_takut=='on' ? 'checked="checked"'  : '' ) ?> /> Takut
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_tidak_masalah" name="skala_psikologi_tidak_masalah" type="checkbox" <?= ($information->skala_psikologi_tidak_masalah=='on' ? 'checked="checked"'  : '' ) ?> /> Tidak Masalah
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_bunuh_diri" name="skala_psikologi_bunuh_diri" type="checkbox" <?= ($information->skala_psikologi_bunuh_diri=='on' ? 'checked="checked"'  : '' ) ?> /> Kecenderungan Bunuh Diri
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_depresi" name="skala_psikologi_depresi" type="checkbox" <?= ($information->skala_psikologi_depresi=='on' ? 'checked="checked"'  : '' ) ?> /> Depresi
                      <span></span>
                    </label>
                    <label class="m-checkbox">
                      <input id="skala_psikologi_lainnya" name="skala_psikologi_lainnya" type="checkbox" <?= ($information->skala_psikologi_lainnya=='on' ? 'checked="checked"'  : '' ) ?> /> Lain-lainnya
                      <span></span>
                    </label>
                    <input id="skala_psikologi_lainnya_desc" name="skala_psikologi_lainnya_desc" class="form-control form-control-sm m-input" type="text" value="<?= $information->skala_psikologi_lainnya_desc ?>" placeholder="Lain-lainnya">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_7" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-6 col-12">
              <div class="form-group row">
                <label class="col-md-4 col-12 col-form-label">Resiko Jatuh</label>
                <div class="col-md-8 col-12">
                  <div class="m-radio-inline">
                    <label class="m-radio">
                      <input id="resiko_jatuh" name="resiko_jatuh" type="radio" value="Rendah" <?=($information->resiko_jatuh=='Rendah' ? 'checked="checked"' : '') ?> /> Rendah
                      <span></span>
                    </label>
                    <label class="m-radio">
                      <input id="resiko_jatuh" name="resiko_jatuh" type="radio" value="Tinggi" <?=($information->resiko_jatuh=='Tinggi' ? 'checked="checked"' : '') ?> /> Tinggi
                      <span></span>
                    </label>
                  </div>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-4 col-12 col-form-label">Alergi</label>
                <div class="col-md-8 col-12">
                  <textarea id="resiko_jatuh_alergi" name="resiko_jatuh_alergi" class="form-control form-control-sm m-input" rows="4" placeholder="Alergi"><?= $information->resiko_jatuh_berat_badan ?></textarea>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-4 col-12 col-form-label">Tinggi Badan</label>
                <div class="col-md-8 col-12">
                  <input id="resiko_jatuh_tinggi_badan" name="resiko_jatuh_tinggi_badan" class="form-control form-control-sm m-input" type="text" value="<?= $information->resiko_jatuh_tinggi_badan ?>" placeholder="Tinggi Badan">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-4 col-12 col-form-label">Berat Badan</label>
                <div class="col-md-8 col-12">
                  <input id="resiko_jatuh_berat_badan" name="resiko_jatuh_berat_badan" class="form-control form-control-sm m-input" type="text" value="<?= $information->resiko_jatuh_berat_badan ?>" placeholder="Berat Badan">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_8" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <center>
                <div id="odontogram-awal" class="hasSVG">
                  <svg version="1.1" width="620px" height="280px">
                    <g transform="scale(1.5)">
                      <g transform="translate(385,150)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">38</text>
                      </g>
                      <g transform="translate(360,150)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">37</text>
                      </g>
                      <g transform="translate(335,150)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">36</text>
                      </g>
                      <g transform="translate(310,150)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">35</text>
                      </g>
                      <g transform="translate(285,150)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">34</text>
                      </g>
                      <g transform="translate(260,150)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">33</text>
                      </g>
                      <g transform="translate(235,150)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">32</text>
                      </g>
                      <g transform="translate(210,150)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">31</text>
                      </g>
                      <g transform="translate(310,100)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">75</text>
                      </g>
                      <g transform="translate(285,100)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">74</text>
                      </g>
                      <g transform="translate(260,100)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">73</text>
                      </g>
                      <g transform="translate(235,100)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">72</text>
                      </g>
                      <g transform="translate(210,100)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">71</text>
                      </g>
                      <g transform="translate(310,50)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">65</text>
                      </g>
                      <g transform="translate(285,50)">
                        <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">64</text>
                      </g>
                      <g transform="translate(260,50)">
                        <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                        <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">63</text></g><g transform="translate(235,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">62</text></g><g transform="translate(210,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">61</text></g><g transform="translate(385,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">28</text></g><g transform="translate(360,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">27</text></g><g transform="translate(335,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">26</text></g><g transform="translate(310,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">25</text></g><g transform="translate(285,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">24</text></g><g transform="translate(260,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">23</text></g><g transform="translate(235,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">22</text></g><g transform="translate(210,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">21</text></g><g transform="translate(175,150)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">41</text></g><g transform="translate(150,150)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">42</text></g><g transform="translate(125,150)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">43</text></g><g transform="translate(100,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">44</text></g><g transform="translate(75,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">45</text></g><g transform="translate(50,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">46</text></g><g transform="translate(25,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">47</text></g><g transform="translate(0,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">48</text></g><g transform="translate(175,100)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">81</text></g><g transform="translate(150,100)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">82</text></g><g transform="translate(125,100)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">83</text></g><g transform="translate(100,100)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">84</text></g><g transform="translate(75,100)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">85</text></g><g transform="translate(175,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">51</text></g><g transform="translate(150,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">52</text></g><g transform="translate(125,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">53</text></g><g transform="translate(100,50)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">54</text></g><g transform="translate(75,50)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">55</text></g><g transform="translate(175,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">11</text></g><g transform="translate(150,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">12</text></g><g transform="translate(125,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">13</text></g><g transform="translate(100,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">14</text></g><g transform="translate(75,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">15</text></g><g transform="translate(50,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">16</text></g><g transform="translate(25,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">17</text></g><g transform="translate(0,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">18</text>
                      </g>
                    </g>
                  </svg>
                </div>
                <button type="button" class="btn btn-outline-primary m-btn--pill btn-sm btn-all-element">
                  Semua Elemen Gigi
                </button>
                <hr>
              </center>
            </div>
            <div class="col-md-6 col-12">
              <div class="form-group row">
                <label class="col-md-12 col-12 col-form-label">Diagnosa</label>
                <div class="col-md-12 col-12">
                  <textarea id="status_lokalis_diagnosa" name="status_lokalis_diagnosa" class="form-control form-control-sm m-input" rows="20" placeholder="Diagnosa" style="height: 105px;"><?= $information->status_lokalis_diagnosa ?></textarea>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-12">
              <div class="form-group row">
                <label class="col-md-12 col-12 col-form-label">Rencana Bekerja</label>
                <div class="col-md-12 col-12">
                  <textarea id="status_lokalis_rencana_bekerja" name="status_lokalis_rencana_bekerja" class="form-control form-control-sm m-input" rows="20" placeholder="Rencana Bekerja" style="height: 105px;"><?= $information->status_lokalis_rencana_bekerja ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane" id="m_tabs_6_9" role="tabpanel" style="min-height: 200px;">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="form-group row">
                <label class="col-md-2 col-12 col-form-label">Hasil Pemeriksaan</label>
                <div class="col-md-10 col-12">
                  <textarea id="evaluasi_hasil" name="evaluasi_hasil" class="form-control form-control-sm m-input" rows="20" placeholder="Hasil Pemeriksaan" style="height: 105px;"><?= $information->evaluasi_hasil ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  var initDokter  = '{{$dataIgd->dokter_id}}';

  $('.tanggal').datepicker({
    format : "dd-mm-yyyy",
    autoclose : true
  });

  $('.pukul').timepicker({
      minuteStep: 1,
      showSeconds: true,
      showMeridian: false,
      snapToStep: true
  });

  $('#id_dokter').select2({
    ajax: {
      url:        'master/optionDokter',
      dataType:   'json',
      delay:      500,
      data: function (params) {
        return {
          q: params.term,
          page: 30
        };
      },
      processResults: function (data, params) {
        params.page = params.page || 1;

        return {
          results: data.items,
          pagination: {
            more: (params.page * 30) < data.total_count
          }
        };
      },
      cache: true
    },
    placeholder: '-- Pilih Nama Pasien --',
    minimumInputLength: 3,
    templateResult: formatRepoDokter,
    templateSelection: formatRepoSelectionDokter
  });

  function formatRepoDokter (repo) {
    if (repo.loading) {
      return repo.text;
    }

    var $container = $(
      "<div class='select2-result-repository clearfix'>" +
        "<div class='select2-result-repository__meta'>" +
          "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
        "</div>" +
      "</div>"
    );

    $container.find(".select2-result-repository__title").text(repo.nama);

    return $container;
  }

  function formatRepoSelectionDokter (repo) {
    return repo.nama || repo.nama;
  }

  if (initDokter!='') {
    $('.select2-selection__rendered').html('{{$dataIgd->dokter->nama}}');
  }
</script>