<section class="cms-table-card">
    <div class="cms-table-card-head">
        <div><h2>{{ $title }}</h2>@isset($subtitle)<p>{{ $subtitle }}</p>@endisset</div>
    </div>
    <div class="cms-table-scroll">
        <table class="cms-activity-table">
            <thead><tr>@foreach ($headers as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="{{ count($headers) }}" class="cms-table-empty">{{ $emptyMessage }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
