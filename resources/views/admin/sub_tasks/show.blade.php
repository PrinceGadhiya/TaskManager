<x-app-layout>
    <div class="container mt-5">
        <div class="card mb-5">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title">Show Task</h5>
                    <a href="{{ route('admin.subTaskIndex', $task->task_id) }}" class="btn btn-primary"> Back</a>
                </div>
                
                <div class="row">
                    <div class="mb-3">
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="$task->title" readonly/>
                    </div>
                    <div class="mb-3">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea class="form-control" id="description" name="description" rows="3" readonly>{{ $task->description }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>