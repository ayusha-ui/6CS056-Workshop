
<nav>
    <div class="navbar">

        {{-- Website brand --}}
        <a href="{{ url('/') }}">
            <strong>Training Institute</strong>
        </a>

        @auth
            {{-- Links for logged-in users --}}

            <a href="{{ route('courses.index') }}">Courses</a>

            <a href="{{ route('students.index') }}">Students</a>

            {{-- Display logged-in user --}}
            
                Logged in as {{ auth()->user()->name }}
                {{ auth()->user()->isAdmin() ? '(admin)' : '' }}
            

            {{-- Logout form --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Log Out</button>
            </form>

        @endauth

        @guest
            {{-- Links for guests --}}

            <a href="{{ route('register') }}">Register</a>

            <a href="{{ route('login') }}">Login</a>

        @endguest

    </div>
</nav>
