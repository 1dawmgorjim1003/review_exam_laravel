<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="bg-neutral-secondary-soft border-b border-default">
            <tr>
                @foreach($h as $i)
                    <th scope="col" class="px-6 py-3 font-medium">
                        {{ $i }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($d as $i)
            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                @foreach ($i as $j)
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{ $j }}
                    </th>                    
                @endforeach
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    <a href="{{ route($o . '.show', $i['id']) }}">See info</a>
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    <a href="{{ route($o . '.edit', $i['id']) }}">Edit</a>
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    <form action="{{ route($o . '.destroy', $i['id']) }}" method="POST" 
                        onsubmit="return confirm('Are you sure you want to delete this object?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-600 hover:text-red-800 font-medium hover:underline transition duration-200">
                            Delete
                        </button>
                    </form>
                </th> 
            </tr>                
            @endforeach
        </tbody>
    </table>
</div>