<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>
    <h1>Student Information</h1>
    
    <div>
        @foreach($students as $student)
            <div style="border: 1px solid #ccc; padding: 15px; margin: 10px 0;">
                <p><strong>ID:</strong> {{ $student->id }}</p>
                <p><strong>Name:</strong> {{ $student->name }}</p>
                <p><strong>Email:</strong> {{ $student->email }}</p>
                <p><strong>Course:</strong> {{ $student->course }}</p>
                <p><strong>Year Level:</strong> {{ $student->year_level }}</p>
            </div>
        @endforeach
    </div>
</body>
</html>