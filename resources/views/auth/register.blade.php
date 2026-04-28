  @extends('layouts/layout')
 @section('styles')
  <style>
  .register-card {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
			    margin-left: 34%;
        }

        .register-card h3 {
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }

        .btn-custom {
            background: #4e73df;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #2e59d9;
        }

        .login-link {
            font-size: 14px;
        }
    </style>
@stop
 @section('content')
  
</head>

<body>

<div class="register-card">
    <h3>Create Account</h3>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Full Name"
                   class="form-control @error('name') is-invalid @enderror"
                   required>

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Email Address"
                   class="form-control @error('email') is-invalid @enderror"
                   required>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <input type="password"
                   name="password"
                   placeholder="Password"
                   class="form-control @error('password') is-invalid @enderror"
                   required>

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <input type="password"
                   name="password_confirmation"
                   placeholder="Confirm Password"
                   class="form-control"
                   required>
        </div>
		 
            

            <!-- Role Selection -->
<div class="mb-3">
    <label for="role" class="form-label">Register As</label>

    <select name="role"
            id="role"
            class="form-select @error('role') is-invalid @enderror"
            required>

        <option value="">-- Select Role --</option>
        
		 
		 <option value="instructor" {{ old('role') == 'instructor' ? 'selected' : '' }}>
            Instructor
        </option>
		<option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>
            Student
        </option>	
			 
		 
       
		
    </select>

    @error('role')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
      

	  
        <!-- Button -->
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-custom text-white">
                Register
            </button>
        </div>

        <div class="text-center">
            <a href="{{ route('login') }}" class="login-link text-decoration-none">
                Already have an account?
            </a>
        </div>

    </form>
</div>
@stop