 <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{url('/')}}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><i class="fa fa-book me-3"></i>eLEARNING</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{url('/')}}" class="nav-item nav-link active">Home</a>
						 @auth
					@if(auth()->user()->role === 'admin')
						<a href="{{ route('admin.dashboard') }}" class="nav-item nav-link">Admin Dashboard</a>
						<a href="{{url('admin/allusers')}}" class="nav-item nav-link">All Users</a>
						<a href="{{ route('admin.courses.monitor') }}" class="nav-item nav-link">Monitor Courses</a>
				 @endif
			@endauth

			@guest
				 
			@endguest
			 @auth
				@if(auth()->user()->role === 'instructor' || auth()->user()->role === 'teacher')
				 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Courses</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ url('course/create') }}" class="dropdown-item">Create</a>
                        <a href="{{ url('course/show') }}" class="dropdown-item">Show</a>
						<a href="{{ route('categories.index') }}" class="dropdown-item">Categories</a>
                         
                    </div>
                </div>
			@endif
			@endauth
			@auth
				@if(auth()->user()->role === 'student')
					<a href="{{ route('my-learning.index') }}" class="nav-item nav-link">My Learning</a>
				@endif
			@endauth
                 @auth
				<a href="{{route('profile.edit')}}" class="nav-item nav-link">Profile</a>
				 @endauth
				@guest 
			     
				 <a href="{{ route('register') }}" class="nav-item nav-link">Register</a>
            

				@endguest
                </div>
			 @auth 
			  <a href="{{ route('logout') }}" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block"> Log Out<i class="fa fa-arrow-right ms-3"></i></a>
        
			 @endauth
			@guest 
            <a href="{{ route('login') }}" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Login<i class="fa fa-arrow-right ms-3"></i></a>
        
		 @endguest
		</div>
    </nav>
    <!-- Navbar End -->