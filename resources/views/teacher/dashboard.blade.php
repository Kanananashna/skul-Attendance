<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Teacher Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">
                        Welcome, Teacher!
                    </h3>

                    <p class="text-gray-600">
                        Manage your assigned classes and keep track of
                        student attendance.
                    </p>
                </div>
            </div>

            <!-- Teacher Dashboard Navigation -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <a href="#"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <h4 class="text-lg font-bold text-gray-800 mb-2">
                        My Classes
                    </h4>
                    <p class="text-gray-600 text-sm">
                        View the classes assigned to you.
                    </p>
                </a>

                <a href="#"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <h4 class="text-lg font-bold text-gray-800 mb-2">
                        My Students
                    </h4>
                    <p class="text-gray-600 text-sm">
                        View students belonging to your assigned classes.
                    </p>
                </a>

                <a href="#"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <h4 class="text-lg font-bold text-gray-800 mb-2">
                        Record Attendance
                    </h4>
                    <p class="text-gray-600 text-sm">
                        Record daily attendance for your assigned classes.
                    </p>
                </a>

                <a href="#"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <h4 class="text-lg font-bold text-gray-800 mb-2">
                        Attendance History
                    </h4>
                    <p class="text-gray-600 text-sm">
                        Review previously recorded attendance.
                    </p>
                </a>

                <a href="#"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <h4 class="text-lg font-bold text-gray-800 mb-2">
                        Attendance Reports
                    </h4>
                    <p class="text-gray-600 text-sm">
                        View attendance summaries for your classes.
                    </p>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
                    <h4 class="text-lg font-bold text-gray-800 mb-2">
                        My Profile
                    </h4>
                    <p class="text-gray-600 text-sm">
                        Update your account information and password.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
