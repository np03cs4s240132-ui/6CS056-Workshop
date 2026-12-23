
<nav class="bg-gray-900 px-4 py-4 text-white sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-wide">
            Student Management System
        </a>

        <div class="flex flex-wrap items-center gap-5">

            @guest
                <a href="{{ url('/register') }}"
                   class="text-gray-300 hover:text-white transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="text-gray-300 hover:text-white transition">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="text-gray-300 hover:text-white transition">
                    Courses
                </a>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
