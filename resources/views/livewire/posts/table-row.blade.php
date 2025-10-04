<tr class="{{ $post->is_archived ? 'bg-gray-200 border border-black text-gray-400' : '' }}">
    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $post->id }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $post->title }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $post->content }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-center">
        {{-- <a href="#" wire:click="archive" class="text-blue-600 hover:underline border px-4 py-2 bg-blue-100 hover:bg-blue-500">Archive </a> --}}
        <a href="#"
            wire:click="archive"
            wire:confirm="Are you sure you want to archive this user?"
            class="text-blue-600 hover:underline border px-4 py-2 bg-blue-100
            hover:bg-blue-300">Archive</a>
        <a href="#" class="text-red-600 hover:underline border px-4 py-2 bg-red-100
            hover:bg-red-300">Delete</a>
    </td>
</tr>