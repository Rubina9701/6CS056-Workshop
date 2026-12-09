
<nav class="navbar">

    <div class="navbar-container">

        <!-- Website Brand -->
        <a href="{{ url('/') }}" class="brand">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="nav-links">

            <a
                href="{{ route('students.index') }}"
                class="{{ request()->routeIs('students.*') ? 'active' : '' }}"
            >
                Students
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"
            >
                Courses
            </a>

        </div>

    </div>

</nav>
