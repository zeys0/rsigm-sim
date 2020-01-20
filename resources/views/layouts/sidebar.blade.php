<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul id="nav" class="nav nav-primary">
                <li class="nav-item">
                    <a href="{{ url('/home') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a data-toggle="collapse" href="#admin" class="collapsed" aria-expanded="false">
                        <i class="fas fa-user-cog"></i>
                        <p>Admin</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="admin">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ url('admin/users') }}">
                                    <span class="sub-item">Users</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/karyawan') }}">
                                    <span class="sub-item">Karyawan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/diagnosa') }}">
                                    <span class="sub-item">Diagnosa</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/pendidikan') }}">
                                    <span class="sub-item">Pendidikan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/pekerjaan') }}">
                                    <span class="sub-item">Pekerjaan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/pasien') }}">
                                    <span class="sub-item">Data Pasien</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/tindakan') }}">
                                    <span class="sub-item">Tindakan Umum</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/tindakan/gizi') }}">
                                    <span class="sub-item">Tindakan Gizi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/tindakan/rawatinap') }}">
                                    <span class="sub-item">Tindakan Rawat Inap</span>
                                </a>
                            </li>
                            <li>
                              <a href="{{ url('admin/obat-kategori') }}">
                                  <span class="sub-item">Kategori Obat</span>
                              </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/obat-satuan') }}">
                                    <span class="sub-item">Satuan Obat</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/masterObatSupplier') }}">
                                    <span class="sub-item">Supplier Obat</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/masterObat') }}">
                                    <span class="sub-item">Obat</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ url('pendaftaran')}}">
                        <i class="fas fa-user-plus"></i>
                        <p>Pendaftaran</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('igd')}}">
                        <i class="fas fa-medkit"></i>
                        <p>IGD</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('oralScreening')}}">
                        <i class="fas fa-teeth-open"></i>
                        <p>Oral Screening</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('radiologi')}}">
                        <i class="fas fa-teeth"></i>
                        <p>Radiologi</p>
                    </a>
                </li>
                <li class="nav-item">
                  <a data-toggle="collapse" href="#spesialis" class="collapsed" aria-expanded="false">
                      <i class="fas fa-tooth"></i>
                      <p>Spesialis</p>
                      <span class="caret"></span>
                  </a>
                  <div class="collapse" id="spesialis">
                      <ul class="nav nav-collapse">
                          <li>
                              <a href="#">
                                  <span class="sub-item">Poli Anak</span>
                              </a>
                          </li>
                          <li>
                              <a href="#">
                                  <span class="sub-item">Poli Bedah Mulut</span>
                              </a>
                          </li>
                          <li>
                              <a href="#">
                                  <span class="sub-item">Poli Konservasi</span>
                              </a>
                          </li>
                          <li>
                              <a href="#">
                                  <span class="sub-item">Poli Orto</span>
                              </a>
                          </li>
                          <li>
                              <a href="#">
                                  <span class="sub-item">Poli Perio</span>
                              </a>
                          </li>
                          <li>
                              <a href="#">
                                  <span class="sub-item">Poli Prosto</span>
                              </a>
                          </li>
                      </ul>
                  </div>
              </li>
                <li class="nav-item">
                    <a href="{{ url('rawatInap')}}">
                        <i class="fas fa-procedures"></i>
                        <p>Rawat Inap</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a data-toggle="collapse" href="#spesialis" class="collapsed" aria-expanded="false">
                        <i class="fas fa-tooth"></i>
                        <p>Spesialis</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="spesialis">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ url('spesialis')}}">
                                    <span class="sub-item">Poli Anak</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Poli Bedah Mulut</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Poli Konservasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Poli Orto</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Poli Perio</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Poli Prosto</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ url('rujukanEksternal')}}">
                        <i class="fas fa-paper-plane"></i>
                        <p>Rujukan Eksternal</p>
                    </a>
                </li>
                <li class="nav-section">
                  <span class="sidebar-mini-icon">
                    <i class="fa fa-ellipsis-h"></i>
                  </span>
                  <h4 class="text-section">Laporan-Laporan</h4>
                </li>
                <li class="nav-item">
                  <a href="{{ url('radiologi/report')}}">
                      <i class="fas fa-file-medical-alt"></i>
                      <p>Lap. Radiologi</p>
                  </a>
              </li>
            </ul>
        </div>
        </li>
        </ul>
    </div>
</div>
<!-- End Sidebar -->
