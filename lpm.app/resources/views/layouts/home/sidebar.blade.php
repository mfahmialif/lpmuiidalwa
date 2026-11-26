<div class="theme-drawer drawer-additional" data-position="right">
    <div class="drawer-headings">
        <a class="header-logo" href="/" aria-label="LPM UII Dalwa">
            <img src="{{ asset('home') }}/assets/img/logo.png" alt="Logo LPM UII Dalwa" width="189" height="32"
                loading="lazy" />
        </a>
        <drawer-opener class="svg-wrapper menu-close" data-drawer=".drawer-additional">
            <svg width="30px" height="30px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M8.00386 9.41816C7.61333 9.02763 7.61334 8.39447 8.00386 8.00395C8.39438 7.61342 9.02755 7.61342 9.41807 8.00395L12.0057 10.5916L14.5907 8.00657C14.9813 7.61605 15.6144 7.61605 16.0049 8.00657C16.3955 8.3971 16.3955 9.03026 16.0049 9.42079L13.4199 12.0058L16.0039 14.5897C16.3944 14.9803 16.3944 15.6134 16.0039 16.0039C15.6133 16.3945 14.9802 16.3945 14.5896 16.0039L12.0057 13.42L9.42097 16.0048C9.03045 16.3953 8.39728 16.3953 8.00676 16.0048C7.61624 15.6142 7.61624 14.9811 8.00676 14.5905L10.5915 12.0058L8.00386 9.41816Z"
                    fill="currentColor" />
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M23 12C23 18.0751 18.0751 23 12 23C5.92487 23 1 18.0751 1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12ZM3.00683 12C3.00683 16.9668 7.03321 20.9932 12 20.9932C16.9668 20.9932 20.9932 16.9668 20.9932 12C20.9932 7.03321 16.9668 3.00683 12 3.00683C7.03321 3.00683 3.00683 7.03321 3.00683 12Z"
                    fill="currentColor" />
            </svg>
        </drawer-opener>
    </div>
    <div class="drawer-content">
        <div class="drawer-block">
            <div class="drawer-heading text text-18">Our Services</div>
            <ul class="drawer-additional-menu list-unstyled flex-direction-column">
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('news.index') }}">Accreditation Guide</a>
                </li>
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('activity.index') }}">Activity</a>
                </li>
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('accreditation.index') }}">Accreditation Documents</a>
                </li>
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('accreditation-certificate.index') }}">Accreditation Certificate</a>
                </li>
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('dosen-competency.index') }}">Lecturer Competency</a>
                </li>
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('admin.ami.dashboard') }}">AMI</a>
                </li>
                @if(\Auth::check())
                <li class="nav-item">
                    <a class="menu-link" href="javascript:void(0);"
                        onclick="document.getElementById('logout').submit();">Logout</a>
                    <form action="{{ route('logout') }}" method="POST" id="logout" class="d-none">
                        @csrf
                    </form>
                </li>
                @else
                <li class="nav-item">
                    <a class="menu-link" href="{{ route('login') }}">Login</a>
                </li>
                @endif
            </ul>
        </div>
        <div class="drawer-block drawer-block-contact">
            <div class="drawer-heading text text-18">Quick Contact</div>
            <ul class="drawer-additional-menu list-unstyled flex-direction-column">
                <li class="nav-item">
                    <div class="menu-link no-hover">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        Jl. Raya Raci No.51, RT.04/RW.03, Panumbuan, Raci, Kec. Bangil, Pasuruan, Jawa Timur 67153
                    </div>
                </li>
                <li class="nav-item">
                    <a class="menu-link" href="mailto:lpm@uiidalwa.ac.id">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z" />
                        </svg>
                        lpm@uiidalwa.ac.id
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
