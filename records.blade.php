@extends('layouts.app')
@section('title', 'Records and Reports')

@section('content')
<div class="card">
  <form method="GET" action="{{ route('records') }}" style="display:flex;gap:10px;margin-bottom:18px;">
    <input type="text" name="q" value="{{ $search }}" placeholder="Search records..." style="margin:0;">
    <button type="submit" class="btn">Search</button>
  </form>

  <h3 style="font-size:15px;color:#0f2c4c;margin-bottom:10px;">Application Summary</h3>
  <div style="max-width:480px;height:200px;margin-bottom:20px;">
    <canvas id="summaryChart"></canvas>
  </div>

  <table>
    <thead><tr><th>Document</th><th>Organization</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      @forelse($records as $rec)
        <tr>
          <td>{{ $rec['document'] }}</td>
          <td>{{ $rec['org'] }}</td>
          <td><span class="badge {{ $rec['status'] }}">{{ $rec['status'] }}</span></td>
          <td>{{ $rec['date']->format('M d, Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="4">No records found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<script>
  new Chart(document.getElementById('summaryChart'), {
    type: 'bar',
    data: {
      labels: ['Accreditation', 'Events', 'Financial'],
      datasets: [{
        data: [{{ $chartData['accreditation'] }}, {{ $chartData['events'] }}, {{ $chartData['financial'] }}],
        backgroundColor: ['#1e3a8a', '#eab308', '#38bdf8']
      }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
  });
</script>
@endsection