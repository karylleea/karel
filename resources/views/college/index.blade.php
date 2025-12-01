<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="container mx-auto py-8">
    <h1>College List</h1>

    
    <form action="{{ route('college.store') }}" method="POST" class="mb-8 bg-white p-6 rounded shadow-md max-w-md mx-auto">
        @csrf
        <div class="mb-4">
            <label for="course" class="block text-gray-700 font-bold mb-2">Course</label>
            <input type="text" name="course" id="course" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300" required>
        </div>
        <div class="mb-4">
            <label for="collegeName" class="block text-gray-700 font-bold mb-2">College Name</label>
            <input type="text" name="collegeName" id="collegeName" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300" required>
        </div>
        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Add College</button>
    </form>

    <div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded shadow-md">
        <thead>
            <tr>
                <th class="px-6 py-3 bg-gray-200 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">College Name</th>
                <th class="px-6 py-3 bg-gray-200 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Course</th>
            </tr>
        </thead>
        <tbody>
            @forelse($colleges as $college)
                <tr class="border-b">
                    <td class="px-6 py-4">{{ $college->collegeName }}</td>
                    <td class="px-6 py-4">{{ $college->course }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="px-6 py-4 text-center text-gray-500">No colleges found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
 </body>
</html>
<div class="container">
    <h1>College List</h1>
    <table class="table">
        <thead>
            <tr>
                <th>College Name</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            @forelse($colleges as $college)
                <tr>
                    <td>{{ $college->collegeName }}</td>
                    <td>{{ $college->course }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No colleges found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
