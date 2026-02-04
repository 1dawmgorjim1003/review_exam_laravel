<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default text-center">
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
            @php($haveDad = false)
            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
            @foreach ($d as $i)    
            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                @if (!is_array($i))
                    {{ $i }}
                @else
                    @php($haveDad = true)
                @endif
            </th>         
            @endforeach
            </tr>
        </tbody>
    </table>
</div>

@if ($haveDad)
    <h1 class="text-2xl font-semibold text-gray-800 pt-5 pb-5">
        Owner's Info
    </h1>
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default text-center">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="bg-neutral-secondary-soft border-b border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    ID
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Name
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Email
                </th>
            </tr>
        </thead>
        <tbody>
            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">    
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $d['user']['id'] }}
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $d['user']['name'] }}
                </th> 
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $d['user']['email'] }}
                </th> 
            </tr>
        </tbody>
    </table>
</div>
@else
    
@endif