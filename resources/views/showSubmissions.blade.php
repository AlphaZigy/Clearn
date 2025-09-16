<x-lecturer-layout>
    <div class="float-right py-16 px-8 mt-8" style="width: 98%">
        <div class="bg-green-700 rounded-lg shadow-md w-full flex-1 px-8 pt-0 pb-8">
            <h1 class="font-medium text-6xl text-gray-300 py-8">Submissions</h1>
        </div>
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">Student Name</th>
                    <th class="px-4 py-2">Submitted Code</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($submissions as $submission)
                    <tr>
                        <td class="border px-4 py-2">{{ $submission->student->name }}</td>
                        <td class="border px-4 py-2">{{ Str::limit($submission->code, 50) }}</td>
                        <td class="border px-4 py-2">{{ $submission->status }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('lecturer.submissions.show', $submission->id) }}"
                                class="text-blue-500">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-lecturer-layout>
