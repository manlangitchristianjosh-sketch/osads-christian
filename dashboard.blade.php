@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
  <div class="card" style="text-align:center;">
    <div style="font-size:28px;font-weight:700;">{{ $counts['pending'] }}</div>
    <div style="font-size:13px;color:#64748b;">Pending</div>
  </div>
  <div class="card" style="text-align:center;">
    <div style="font-size:28px;font-weight:700;">{{ $counts['revision'] }}</div>
    <div style="font-size:13px;color:#64748b;">For Revision</div>
  </div>
  <div class="card" style="text-align:center;">
    <div style="font-size:28px;font-weight:700;">{{ $counts['approved'] }}</div>
    <div style="font-size:13px;color:#64748b;">Approved</div>
  </div>
</div>

<div class="card">
  <h3 style="margin-bottom:12px;color:#0f2c4c;">Recent Submissions</h3>
  <table>
    <thead><tr><th>Document</th><th>Date</th><th>Status</th></tr></thead>
    <tbody>
      @forelse($recentSubmissions as $sub)
        <tr>
          <td>{{ $sub['document'] }}</td>
          <td>{{ $sub['date']->format('M d, Y') }}</td>
          <td><span class="badge {{ $sub['status'] }}">{{ $sub['status'] }}</span></td>
        </tr>
      @empty
        <tr><td colspan="3">No submissions yet. Use the sidebar to create one.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection