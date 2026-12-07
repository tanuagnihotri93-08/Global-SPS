@extends('admin.layouts.app')
@section('title', 'Inquiry Details | GLOBAL SPS CMS')
@section('page-title', 'Inquiry details')
@section('admin-content')
<section class="cms-editor-heading"><div><p class="cms-eyebrow">CUSTOMER RELATIONSHIPS</p><h2>{{ $enquiry->name }}</h2><p>{{ $enquiry->inquiry_type }} inquiry received {{ $enquiry->created_at->format('d M Y, H:i') }}.</p></div><a class="cms-button cms-button-filter" href="{{ route('admin.enquiries.index') }}">Back to inbox</a></section>
<div class="cms-profile-grid cms-detail-grid">
    <section class="cms-command-panel cms-profile-card"><span class="cms-panel-kicker">CONTACT INFORMATION</span><dl class="cms-detail-list"><div><dt>Email</dt><dd><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd></div><div><dt>Phone</dt><dd>{{ $enquiry->phone ?: 'Not provided' }}</dd></div><div><dt>Company</dt><dd>{{ $enquiry->company ?: 'Not provided' }}</dd></div><div><dt>Inquiry type</dt><dd>{{ $enquiry->inquiry_type }}</dd></div><div><dt>Submitted</dt><dd>{{ $enquiry->created_at->format('d M Y, H:i') }}</dd></div></dl></section>
    <section class="cms-command-panel cms-profile-card"><span class="cms-panel-kicker">FOLLOW-UP</span><form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}" class="cms-profile-form">@csrf @method('PATCH')<label>Status<select name="status">@foreach(\App\Models\Enquiry::STATUSES as $status)<option value="{{ $status }}" @selected($enquiry->status === $status)>{{ str($status)->replace('_', ' ')->title() }}</option>@endforeach</select></label><button class="cms-button cms-button-primary" type="submit">Update status</button></form></section>
    <section class="cms-command-panel cms-profile-card cms-detail-message"><span class="cms-panel-kicker">MESSAGE</span><p>{{ $enquiry->message ?: 'No additional message was provided.' }}</p>@if($enquiry->details)<h3>Submitted details</h3><dl class="cms-detail-list">@foreach($enquiry->details as $label => $value)@if($value)<div><dt>{{ str($label)->replace('_', ' ')->title() }}</dt><dd>{{ $value }}</dd></div>@endif @endforeach</dl>@endif</section>
</div>
@endsection
