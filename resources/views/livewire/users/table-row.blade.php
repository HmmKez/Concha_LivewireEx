<tr class="{{ $user->id % 2 == 0 ? 'bg-gray-200 border border-black text-gray-400' : '' }}">
    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $user->name }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $user->email }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $user->created_at }}</td>
    {{-- <td class="px-6 py-4 whitespace-nowrap text-center">
        <a href="#" wire:click="archive" class="text-blue-600 hover:underline border px-4 py-2 bg-blue-100 hover:bg-blue-500">{{  $user->is_archived }} </a>
    </td> --}}
</tr>