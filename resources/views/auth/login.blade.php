@extends('layouts.apps')
@section('content')

<section class="account py-80">
    <div class="container container-lg">
        <!-- Login Attempt/Cooldown Warning -->
        @php
            $attemptsLeft = session('attempts_left');
            $cooldownSeconds = session('cooldown_seconds');
            $cooldownUntil = session('cooldown_until');
            $showWarning = session('show_warning');
        @endphp
        <!-- Moved warning below -->
        <form action="{{route('login')}}" method="POST" name="login-form" >
            @csrf
            <div class="row gy-4">

                <!-- Login Card Start -->
                <div class="col-xl-6 pe-xl-5 mx-auto">
                    <div class="border border-gray-100 hover-border-main-600 transition-1 rounded-16 px-24 py-40 h-100">
                        <h6 class="text-xl mb-32">Login</h6>
                        <div class="mb-24">
                            <label for="username" class="text-neutral-900 text-lg mb-8 fw-medium">Email address</label>
                            <input type="text" class="common-input @error('email') is-invalid @enderror" id="username" value="{{ old('email') }}" placeholder="Enter Email" required="" autocomplete="email" name="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-24">
                            <label for="password" class="text-neutral-900 text-lg mb-8 fw-medium">Password</label>
                            <div class="position-relative">
                                <input type="password" class="common-input @error('password') is-invalid @enderror" id="password" placeholder="Enter Password" value="{{ old('password') }}" required="" name="password">
                                <span class="toggle-password position-absolute top-50 inset-inline-end-0 me-16 translate-middle-y cursor-pointer ph ph-eye-slash" id="#password"></span>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-24 mt-48">
                            @if($showWarning)
                                <div class="alert alert-warning text-center mb-4">
                                    @if($cooldownSeconds && $cooldownSeconds > 0)
                                        <span id="cooldown-message">
                                            Too many login attempts. Please wait <span id="cooldown-timer">{{ ceil($cooldownSeconds/60) }}:{{ str_pad($cooldownSeconds%60, 2, '0', STR_PAD_LEFT) }}</span> minutes to try again.<br>
                                            <span id="cooldown-detail">You will have 1 chance after the timer ends.</span>
                                        </span>
                                    @elseif($attemptsLeft !== null)
                                        <span id="attempts-message">
                                            You have <strong>{{ $attemptsLeft }}</strong> login attempt(s) left.
                                        </span>
                                    @endif
                                </div>
                            @endif
                            <div class="flex-align gap-48 flex-wrap">
                                <button type="submit" class="btn btn-main py-18 px-40 w-100" id="login-btn" @if($cooldownSeconds && $cooldownSeconds > 0) disabled @endif>Log in</button>
                            </div>
                        </div>
                        <div class="mt-48">
                            <a href="{{route('password.request')}}" class="text-danger-600 text-sm fw-semibold hover-text-decoration-underline">Forgot your password?</a> 
                        </div><div class="mt-48"> 
                            <span class="text-secondary">No account yet?</span>
                            <a href="{{route('register')}}" class="text-main-600 text-sm fw-semibold hover-text-decoration-underline">Create Account</a>
                        </div>
                    </div>
                </div>
                <!-- Login Card End -->                
            </div>
        </form>
    </div>
 </section>

@if(isset($cooldownSeconds) && $cooldownSeconds > 0)
<script>
    let seconds = {{ $cooldownSeconds }};
    const timerSpan = document.getElementById('cooldown-timer');
    const loginBtn = document.getElementById('login-btn');
    const detailSpan = document.getElementById('cooldown-detail');
    function updateTimer() {
        if (seconds > 0) {
            let min = Math.floor(seconds / 60);
            let sec = seconds % 60;
            timerSpan.textContent = `${min}:${sec.toString().padStart(2, '0')}`;
            seconds--;
        } else {
            timerSpan.textContent = '0:00';
            loginBtn.disabled = false;
            if (detailSpan) detailSpan.textContent = 'You have 1 chance to login.';
        }
    }
    setInterval(updateTimer, 1000);
</script>
@endif

@endsection
