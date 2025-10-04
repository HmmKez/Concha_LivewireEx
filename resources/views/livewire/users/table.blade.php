<div>
    <p class="text-blue-500 text-4xl">Users Table</p>
    <table class="min-w-full divide-y divide-gray-200">
        <table class="table-auto w-full">
            <thead class="bg-gray-500 text-white">
                <tr>
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2">Created At</th>
                    
                </tr>
            </thead>    
            <tbody class="divide-y divide-gray-200">
                
                @foreach ($users as $user)
                    <livewire:users.table-row :user="$user" :key="$user->id" />
                @endforeach
            </tbody>
        </table>
    </div>
</div>