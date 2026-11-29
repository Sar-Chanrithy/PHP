<main>
    <ul>
        @foreach ($courses as $course)
            <li>{{ $course->id }}</li>
            <li>{{ $course->name }}</li>
            <ul>
                @foreach ($course->students as $student)
                    <li>{{ $student->name }}</li>
                @endforeach
            </ul>
        @endforeach
    </ul>
</main>