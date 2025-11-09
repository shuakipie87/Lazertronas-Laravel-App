<html>
<head>

    <!-- If the path doesnt work, export the css into a stylesheet. Then the path must always be relative to the position of the stylesheet -->
    <style type="text/css">
        html { margin: 0 }
        body { background-image: url({{ $bg }}); background-repeat: no-repeat; background-position: center top;
        }
        .data, .code {
            font-size: 32px;
            font-weight: 800;
            position: absolute;
            left: 410px;
            color: #333;
        }
        .total {
            font-size: {{ ($item->total>99)?182:202 }}px;
            font-weight: 800;
            position: absolute;
            left: 420px;
            top: {{ ($item->total>99)?300:280 }}px;
        }
        @if($item->template==2)
         .data {
            top: 650px;
            left: 50px;
            font-size: 25px;
        }
        .code {
            top: 650px;
            left: 550px;
            font-size: 25px;
        }
        @else
        .data {
            top: 650px;
        }
        .code {
            top: 730px;
        }
        .total {
            color: #8ba969;
        }
        @endif
        @page { size: 850px 850px; }
    </style>

</head>

<body>

<div class="data">{{ $item->discount->ActiveToCarbon->format('Y-m-d') }}</div>
<div class="code">{{ $item->discount->code }}</div>
@if($item->info->is_super != 1)
<div class="total">{{ number_format($item->total,0) }}€</div>
    @endif
</body>
</html>