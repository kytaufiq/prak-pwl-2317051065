<div class="table-container">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="text-white">
                <tr>
                    <th class="px-4 py-3">
                        <i class="fas fa-hashtag me-2"></i>ID
                    </th>
                    <th class="px-4 py-3">
                        <i class="fas fa-user me-2"></i>Nama
                    </th>
                    <th class="px-4 py-3">
                        <i class="fas fa-id-card me-2"></i>NPM
                    </th>
                    <th class="px-4 py-3">
                        <i class="fas fa-school me-2"></i>Kelas
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td class="px-4 py-3">
                        <span class="badge bg-primary badge-custom">{{ $user->id }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center me-3" 
                                 style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <span class="text-white fw-bold">{{ substr($user->nama, 0, 1) }}</span>
                            </div>
                            <span class="fw-semibold">{{ $user->nama }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-muted">{{ $user->nim }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="badge bg-success badge-custom">
                            <i class="fas fa-graduation-cap me-1"></i>{{ $user->nama_kelas }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>