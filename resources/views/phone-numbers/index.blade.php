<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Phone Numbers</title>

    <style>
        *{
            box-sizing:border-box;
        }

        body{
            font-family: Arial, sans-serif;
            margin:40px;
            color:#222;
            background:#fff;
        }

        .container{
            max-width:1000px;
            margin:0 auto;
        }

        h1{
            font-size:48px;
            margin-bottom:30px;
            font-weight:500;
        }

        form{
            margin-bottom:25px;
        }

        .filters-row{
            display:flex;
            gap:15px;
            align-items:center;
            flex-wrap:wrap;
        }

        select,
        button{
            padding:10px 14px;
            font-size:14px;
            border:1px solid #ccc;
            background:#fff;
            border-radius:4px;
        }

        button{
            cursor:pointer;
        }

        button:hover{
            background:#f4f4f4;
        }

        .reset-link{
            text-decoration:none;
            color:#444;
            font-size:14px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        th{
            background:#f4f4f4;
            border:1px solid #ccc;
            padding:12px;
            text-align:left;
            font-weight:600;
        }

        td{
            border:1px solid #ddd;
            padding:12px;
        }

        tbody tr:nth-child(even){
            background:#fafafa;
        }

        .ok{
            color:green;
            font-weight:bold;
        }

        .nok{
            color:red;
            font-weight:bold;
        }

        .pagination-wrapper{
            margin-top:30px;
            display:flex;
            justify-content:center;
        }

        .pagination{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
            align-items:center;
        }

        .pagination-btn{
            display:inline-block;
            min-width:70px;
            text-align:center;
            padding:10px 14px;
            border:1px solid #ccc;
            border-radius:4px;
            background:#fff;
            color:#222;
            text-decoration:none;
            font-size:14px;
        }

        .pagination-btn:hover{
            background:#f2f2f2;
        }

        .pagination-btn.active{
            background:#222;
            color:#fff;
            border-color:#222;
        }

        .pagination-btn.disabled{
            background:#f6f6f6;
            color:#aaa;
            border-color:#ddd;
            cursor:not-allowed;
        }

        .empty-state{
            text-align:center;
            padding:30px;
            color:#666;
        }

    </style>
</head>
<body>

<div class="container">

    <h1>Phone numbers</h1>

    <form method="GET" action="{{ route('phone-numbers.index') }}">
        <div class="filters-row">

            <select name="country">
                <option value="">Select country</option>

                @foreach($countries as $country)
                    <option
                        value="{{ $country }}"
                        {{ $selectedCountry === $country ? 'selected' : '' }}
                    >
                        {{ $country }}
                    </option>
                @endforeach
            </select>


            <select name="state">
                <option value="">All numbers</option>

                <option
                    value="OK"
                    {{ $selectedState === 'OK' ? 'selected' : '' }}
                >
                    Valid phone numbers
                </option>

                <option
                    value="NOK"
                    {{ $selectedState === 'NOK' ? 'selected' : '' }}
                >
                    Invalid phone numbers
                </option>

            </select>


            <button type="submit">
                Filter
            </button>

            <a
                href="{{ route('phone-numbers.index') }}"
                class="reset-link"
            >
                Reset
            </a>

        </div>
    </form>


    <table>
        <thead>
        <tr>
            <th>Country</th>
            <th>State</th>
            <th>Country Code</th>
            <th>Phone Number</th>
        </tr>
        </thead>

        <tbody>

        @forelse($rows as $row)

            <tr>
                <td>
                    {{ $row->country }}
                </td>

                <td class="{{ $row->state === 'OK' ? 'ok' : 'nok' }}">
                    {{ $row->state }}
                </td>

                <td>
                    {{ $row->countryCode }}
                </td>

                <td>
                    {{ $row->phoneNumber }}
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="4" class="empty-state">
                    No phone numbers found.
                </td>
            </tr>

        @endforelse

        </tbody>
    </table>



    @if ($rows->hasPages())

        <div class="pagination-wrapper">
            <div class="pagination">

                {{-- Previous --}}
                @if ($rows->onFirstPage())

                    <span class="pagination-btn disabled">
                Prev
            </span>

                @else

                    <a
                        href="{{ $rows->previousPageUrl() }}"
                        class="pagination-btn"
                    >
                        Prev
                    </a>

                @endif



                {{-- Pages --}}
                @for($page=1; $page <= $rows->lastPage(); $page++)

                    @if($page == $rows->currentPage())

                        <span class="pagination-btn active">
                    {{ $page }}
                </span>

                    @else

                        <a
                            href="{{ $rows->url($page) }}"
                            class="pagination-btn"
                        >
                            {{ $page }}
                        </a>

                    @endif

                @endfor



                {{-- Next --}}
                @if($rows->hasMorePages())

                    <a
                        href="{{ $rows->nextPageUrl() }}"
                        class="pagination-btn"
                    >
                        Next
                    </a>

                @else

                    <span class="pagination-btn disabled">
                Next
            </span>

                @endif

            </div>
        </div>

    @endif


</div>

</body>
</html>
