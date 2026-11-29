<main>
    <ul>
        @foreach ($students as $student)
            <li>{{ $student->id }}</li>   
            <li>{{ $student->name }}</li>   
        @endforeach
        <ul>
            @foreach ($student->courses as $course)
                <li>{{ $course->name }}</li>   
            @endforeach
        </ul>    
    </ul>
</main>