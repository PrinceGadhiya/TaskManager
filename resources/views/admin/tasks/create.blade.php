<x-app-layout>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title">Create Task</h5>
                    <a href="{{ route('admin.taskIndex') }}" class="btn btn-primary"> Back</a>
                </div>
                
                <div class="row">
                    <form action="{{ route('admin.taskStore') }}" method="post" id="CreateForm">
                        @csrf
                        <div class="mb-3">
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full @error('title') is-invalid @enderror" type="text" name="title" :value="old('title')" required/>
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                        <div class="mb-3">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" required></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="mb-3">
                            <x-input-label for="status" :value="__('Status')" />
                            <select name="status" id="status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="working">Working</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <x-input-label for="assigned_to" :value="__('Assign To')" />
                            <select name="assigned_to" id="assigned_to" class="form-control">
                                <option value=""></option>
                                @foreach ($user_list as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>