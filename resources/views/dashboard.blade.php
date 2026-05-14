<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Management') }}
        </h2>
    </x-slot>

    <div class="firstdiv">
        <div class="seconddiv">
            <div class="add">
                <a href="{{ route('student.create') }}">
                    <button class="addstudent">ADD STUDENT</button>
                </a>
            </div>
            <div class="log">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btnlogout">LOGOUT</button>
                </form>
            </div>
        </div>

        <div class="table">
            <table class="student_table">
                <thead>
                    <tr class="titlegap">
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->course }}</td>
                        <td>{{ $student->year_level }}</td>
                        <td>
                            <a href="{{ route('student.edit', $student->id) }}">EDIT</a>
                            <form action="{{ route('student.destroy', $student->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this student?')">DELETE</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">No students yet. Click ADD STUDENT.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div>{{ $students->links() }}</div>
        </div>
    </div>
</x-app-layout>