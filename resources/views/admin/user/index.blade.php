<x-app-layout>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Users List</h5>
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($users) && !empty($users))
                            @foreach ($users as $key => $user)
                                <tr>
                                    <th scope="row">{{ ($key+1) }}</th>
                                    <td>{{ $user->name ?? '' }}</td>
                                    <td>{{ $user->email ?? '' }}</td>
                                    <td>
                                        @if ($user->role !== 'admin')
                                            <div class="d-flex">
                                                <a href="{{ route('admin.showAllTask', $user->id) }}" class="btn btn-primary mr-2">Show Tasks</a>
                                            </div>
                                        @endif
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