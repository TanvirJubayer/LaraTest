@php
$student=['TJ', 'Alex', 'Sam'];
print_r($student);
@endphp 

<table border="1" cellspacing="0" cellpadding="20">
    <tr>
        <th>ID</th>
        <th>Name</th>
    </tr>
    @foreach($student as $key=>$student)
    <tr>
        <td>{{$key}}</td>
        <td>{{$student}}</td>
    </tr>
    @endforeach
</table>