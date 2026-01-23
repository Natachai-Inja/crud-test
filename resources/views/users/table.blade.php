<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Tools</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <!-- Edit -->
                <a href="{{ route('users.edit', $user->id) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <!-- Delete -->
                <form action="{{ route('users.destroy', $user->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('ยืนยันการลบ?')">
                        Del
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
