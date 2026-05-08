<x-app-layout>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title">Tasks List</h5>
                    <a href="{{ route('admin.taskCreate') }}" class="btn btn-primary">+ Create Task</a>
                </div>
                <div class="my-3">
                    <form action="{{ route('admin.taskIndex') }}" method="get">
                        <div class="row">
                            <div class="col-lg-3">
                                <input type="text" name="search" class="form-control" id="search" placeholder="Search By Task Title" value="{{ $search ?? '' }}">
                            </div>
                            <div class="col-lg-3">
                                <select name="status" id="status" class="form-control">
                                    <option value="">All</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="working" {{ $status == 'working' ? 'selected' : '' }}>Working</option>
                                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('admin.taskIndex') }}" class="btn btn-primary">Clear Filter</a>
                            </div>
                        </div>
                    </form>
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
                                    <td>
                                        <form action="{{ route('admin.updateStatus', $task->id) }}" method="post" id="form-{{ $task->id }}">
                                            @csrf
                                            <select name="status" id="status" class="form-control" onchange="$('#form-'+{{ $task->id }}).submit();">
                                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="working" {{ $task->status == 'working' ? 'selected' : '' }}>Working</option>
                                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            @if (auth()->user()->role === 'admin')
                                                <a href="{{ route('admin.taskEdit', $task->id) }}" class="btn btn-primary mr-2">Edit</a>
                                                <a href="{{ route('admin.taskAssign', $task->id) }}" class="btn btn-success mr-2">Assign</a>
                                                <form method="post" action="{{ route('admin.taskDelete', $task->id) }}" class="mr-2">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('admin.taskShow', $task->id) }}" class="btn btn-warning mr-2">Show</a>
                                            <a href="{{ route('admin.subTaskIndex', $task->id) }}" class="btn btn-warning mr-2">Sub Tasks</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4">No Data Found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                {{ $tasks->links(); }}
            </div>
        </div>
    </div>
</x-app-layout>