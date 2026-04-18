<div class="header">
  <div class="header-left">
    <a href="" class="burger-menu"><i data-feather="menu"></i></a>

    <!-- <div class="header-search">
            <i data-feather="search"></i>
            <input type="search" class="form-control">
          </div> -->
    <!-- header-search -->
  </div><!-- header-left -->

  <div class="header-right">
    @php
    $rand=rand(1,4);
    @endphp

    <div class="dropdown dropdown-loggeduser">
      <a href="" class="dropdown-link" data-toggle="dropdown">
        <div class="avatar avatar-sm color_{{$rand}}">
          <!--<img src="https://via.placeholder.com/500/637382/fff" class="rounded-circle" alt=""> --->
          @if((Auth::user()->image) != null)
          <img class="avatar avatar-sm color_{{$rand}}" src="{{Auth::user()->image}} " />
          @else
          <span class="nav_user"> {{substr(Auth::user()->name, 0, 1) }} <span>
              @endif
        </div><!-- avatar -->
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <div class="dropdown-menu-header">
          <div class="media align-items-center">
            <div class="avatar">
              <div class="avatar avatar-sm color_{{$rand}}">
                <!--<img src="https://via.placeholder.com/500/637382/fff" class="rounded-circle" alt=""> --->
                @if((Auth::user()->image) != null)
                <img class="avatar avatar-sm color_{{$rand}}" src="{{Auth::user()->image}} " />
                @else
                <span class="nav_user"> {{substr(Auth::user()->name, 0, 1) }} <span>
                    @endif
              </div><!-- avatar -->
              <!-- <img src="https://via.placeholder.com/500/637382/fff" class="rounded-circle" alt=""> -->
            </div><!-- avatar -->
            @if(Auth::user()->role_id !='SA' && Auth::user()->role_id !='A')
            <a href="{{ route('profile') }}" class="dropdown-item">
              <div class="media-body mg-l-10">
                <h6>{{Auth::user()->name}}</h6>
                <span>{{Auth::user()->emp_id}}</span>
                <br>
                <span>{{ \App\Models\RoleDetails::where('role_id',Auth::user()->role_id)->first()->role_name }} </span>
              </div>
            </a>
            @else
            <div class="media-body mg-l-10">
              <h6>{{Auth::user()->name}} </h6>
              <span>{{ \App\Models\RoleDetails::where('role_id',Auth::user()->role_id)->first()->role_name }} </span>
            </div>
            @endif


          </div><!-- media -->
        </div>
        <div class="dropdown-menu-body">
          @if(Auth::user()->role_id =='SA' || Auth::user()->role_id =='A')
          @else
          <a href="{{ route('profile') }}" class="dropdown-item"><i data-feather="user"></i> View Profile</a>
          @endif
          <a href="{{ route('user.viewpassword') }}" class="dropdown-item"><i data-feather="shield"></i> Change password</a>
          <form method='POST' action="{{ route('logout') }}">
            <button type='submit' class="dropdown-item"><i data-feather="log-out"></i> Sign Out</button>
          </form>
        </div>
      </div><!-- dropdown-menu -->
    </div>
  </div><!-- header-right -->
</div><!-- header -->