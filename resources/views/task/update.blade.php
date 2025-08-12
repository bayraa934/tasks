<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
          Update task
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{route('task.edit',$task->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <label for="" class="block font-medium text-gray-700">Гарчиг</label>
                        <input type="text" name="title" class="mt-1 block w-full border-gray-300 rounded-md " value="{{$task->title}}">
                          <label for="" class="block font-medium text-gray-700">Тайлбар</label>
                          <textarea name="description" id="" cols="30" rows="10" class="mt-1 block w-full border-gray-300 rounded-md ">
                            {{$task->description}}
                          </textarea>
                          <select name="status" id="" class="mt-1 block w-full border-gray-300 rounded-md ">
                            <option value="pending" {{$task->status == 'pending'?'selected' : ''}}>pending</option>
                            <option value="in_progress" {{$task->status == 'in_progress'?'selected' : ''}}>in_progress</option>
                            <option value="completed" {{$task->status == 'complated'?'selected' : ''}}>complated</option>
                          </select>
                          <input type="submit" class="mt-1 inline-flex items-center bg-indigo-600 border border-transparent rounded-md " value="Click">
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
