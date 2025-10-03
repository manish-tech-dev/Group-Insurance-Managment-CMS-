<ul class="tab-list">
    @foreach($tabs as $tab)
        <li class="tab-item">
            <button class="tab-button {{$loop->first ? 'active' : ''}}" onclick="switchTab('{{ $tab['tab'] }}')" data-tab="{{ $tab['tab'] }}">
                <svg class="tab-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path d="{{ $tab['icon'] }}"/>
                </svg>
                {{ $tab['label'] }}
            </button>
        </li>
    @endforeach
</ul>

<script>
    function switchTab(tabName) {
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
        document.getElementById(`${tabName}-tab`)?.classList.add('active');
    }
</script>
