<x-app-layout>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title">Assign Task</h5>
                    <a href="{{ route('admin.taskIndex') }}" class="btn btn-primary"> Back</a>
                </div>
                
                <div class="row">
                    <form action="{{ route('admin.taskAssignStore', $task->id) }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <x-input-label for="assigned_to" :value="__('Assign To')" />
                            <select name="assigned_to" id="assigned_to" class="form-control @error('assigned_to') is-invalid @enderror">
                                <option value=""></option>
                                @foreach ($user_list as $user)
                                    <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                        </div>

                        <button type="submit" class="btn btn-success">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>