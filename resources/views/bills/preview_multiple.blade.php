<form action="{{ route('invoice.download.multiple') }}" method="POST">
@csrf

<table border="1">
<tr>
    <th>Invoice</th>
    <th>Preview</th>
</tr>

@foreach($files as $file)
<tr>
    <td>{{ $file }}</td>
    <td>
        <a href="{{ asset('storage/bills/'.$file) }}" target="_blank">
            Preview
        </a>
    </td>
</tr>

<input type="hidden" name="files[]" value="{{ $file }}">
@endforeach
</table>

<button type="submit">Download All Bills (ZIP)</button>
</form>
