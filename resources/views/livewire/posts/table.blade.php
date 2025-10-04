<div>
    <p class="text-blue-500 text-4xl">Post Table</p>
    <table class="min-w-full divide-y divide-gray-200">
        <table class="table-auto w-full">
            <thead class="bg-gray-500 text-white">
                <tr>
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Title</th>
                    <th class="border px-4 py-2">Content</th>
                    <th class="border px-4 py-2">is Archived</th>
                </tr>
            </thead>    
            <tbody class="divide-y divide-gray-200">
                
                @foreach ($posts as $post)
                    <livewire:posts.table-row :post="$post" :key="$post->id" />
                @endforeach
            </tbody>
        </table>
    </div>
</div>