<x-app-layout>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title">Tasks List</h5>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Assigned To</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($tasks) && !empty($tasks))
                            @foreach ($tasks as $key => $task)
                                <tr>
                                    <th scope="row">{{ ($key+1) }}</th>
                                    <td>{{ $task->title ?? '' }}</td>
                                    <td>{{ $task->user->name ?? '' }}</td>
                                    <td>{{ $task->status ?? 'pending' }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('admin.taskEdit', $task->id) }}" class="btn btn-primary mr-2">Edit</a>
                                            <a href="{{ route('admin.taskAssign', $task->id) }}" class="btn btn-success mr-2">Assign</a>
                                            <form method="post" action="{{ route('admin.taskDelete', $task->id) }}">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>