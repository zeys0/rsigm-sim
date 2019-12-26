<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-primary">
                <li class="nav-item">
                    <a href="{{ url('/home') }}">
                        <i class="la flaticon-analytics"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a data-toggle="collapse" href="#admin" class="collapsed" aria-expanded="false">
                        <i class="la flaticon-lock"></i>
                        <p>Admin</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="admin">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ url('admin/datausers') }}">
                                    <span class="sub-item">Data Users</span>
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
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ url('pendaftaran')}}">
                        <i class="la flaticon-add-user"></i>
                        <p>Pendaftaran</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('igd')}}">
                        <i class="la flaticon-stopwatch"></i>
                        <p>IGD</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('oralScreening')}}">
                        <i class="la flaticon-multimedia"></i>
                        <p>Oral Screening</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('radiologi')}}">
                        <i class="la flaticon-list"></i>
                        <p>Radiologi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('rawatInap')}}">
                        <i class="fas fa-procedures"></i>
                        <p>Rawat Inap</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('rawatInap')}}">
                        <i class="fas fa-procedures"></i>
                        <p>Rujukan Eksternal</p>
                    </a>
                </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a href="{{ url('pendaftaran')}}">
            <i class="la flaticon-add-user"></i>
            <p>Pendaftaran</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ url('igd')}}">
            <i class="la flaticon-stopwatch"></i>
            <p>IGD</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ url('oralScreening')}}">
            <i class="la flaticon-multimedia"></i>
            <p>Oral Screening</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ url('radiologi')}}">
            <i class="la flaticon-list"></i>
            <p>Radiologi</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ url('rawatInap')}}">
            <i class="fas fa-procedures"></i>
            <p>Rawat Inap</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ url('rujukan_eksternal')}}">
            <i class="la flaticon-next"></i>
            <p>Rujukan Eksternal</p>
          </a>
        </li>
      </ul>
    </div>
</div>
<!-- End Sidebar -->
