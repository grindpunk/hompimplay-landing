<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\UserAffiliator;
use App\Models\DataAffiliate;
use App\Models\PaymentKomisiAffiliate;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index_admin(Request $request)
    {
        $ret['account_type'] = Auth::user()->account_type;

        $now = Carbon::now();

        // ── Admin view: aggregate across ALL affiliators ────────────────────
        $ret['all_affiliators']   = UserAffiliator::orderBy('nama_affiliator')->get();
        $ret['all_data_affiliate'] = DataAffiliate::where('status', '!=', 2)
            ->orderByDesc('created_at')->get();

        $ret['total_rev']       = DataAffiliate::where('status', '!=', 2)->sum('jumlah_revenue');
        $ret['total_cust']      = DataAffiliate::where('status', '!=', 2)->sum('jumlah_customer');
        $ret['total_coms']      = DataAffiliate::sum('jumlah_komisi');
        $ret['total_uncoms']    = DataAffiliate::where('status', 1)->sum('jumlah_komisi');
        $ret['total_coms_done'] = DataAffiliate::where('status', 0)->sum('jumlah_komisi');

        $bulanIni = DataAffiliate::where('status', 1)
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('jumlah_komisi');

        $bulanSebelumnya = DataAffiliate::where('status', 1)
            ->whereYear('created_at', $now->copy()->subMonth()->year)
            ->whereMonth('created_at', $now->copy()->subMonth()->month)
            ->sum('jumlah_komisi');

        $ret['komisi_perbulan'] = [(float) $bulanSebelumnya, (float) $bulanIni];
        $ret['selisih_komisi']  = $bulanIni - $bulanSebelumnya;

        $custBulanIni = DataAffiliate::where('status', 1)
            ->whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
            ->sum('jumlah_customer');

        $custBulanSebelumnya = DataAffiliate::where('status', 1)
            ->whereBetween('created_at', [
                $now->copy()->subMonth()->startOfMonth(),
                $now->copy()->subMonth()->endOfMonth()
            ])
            ->sum('jumlah_customer');

        $ret['leads_bulan_ini']      = $custBulanIni;
        $ret['leads_bulan_sebelumnya'] = $custBulanSebelumnya;
        $ret['persentase_leads']     = $custBulanSebelumnya > 0
            ? (($custBulanIni - $custBulanSebelumnya) / $custBulanSebelumnya) * 100
            : ($custBulanIni > 0 ? 100 : 0);

        // Per-affiliator summary for the leaderboard table
        $ret['affiliator_summary'] = UserAffiliator::select('user_affiliator.*')
            ->selectRaw('COALESCE(SUM(CASE WHEN da.status != 2 THEN da.jumlah_revenue ELSE 0 END), 0) AS sum_revenue')
            ->selectRaw('COALESCE(SUM(da.jumlah_komisi), 0) AS sum_komisi')
            ->selectRaw('COALESCE(SUM(CASE WHEN da.status != 2 THEN da.jumlah_customer ELSE 0 END), 0) AS sum_customer')
            ->leftJoin('data_affiliate as da', 'da.id_user', '=', 'user_affiliator.id_user')
            ->groupBy('user_affiliator.id_user_affiliator')
            ->orderByDesc('sum_revenue')
            ->get();

        // Null-safe: admin has no personal affiliator profile
        $ret['user_affiliator'] = null;
        $ret['data_affiliate']  = collect();

        return view('dashboard.index_admin', $ret);
    }

    public function index_member(Request $request)
    {
        $id_user = Auth::user()->id;
        $ret['account_type'] = Auth::user()->account_type;

        $user_affiliator = UserAffiliator::where('id_user', $id_user)->first();
        $ret['user_affiliator'] = $user_affiliator;

        $data_affiliate = DataAffiliate::where('id_user', $id_user)->where('status', '!=', 2)->get();
        $ret['data_affiliate'] = $data_affiliate;

        $total_rev = DataAffiliate::where('id_user', $id_user)->where('status', '!=', 2)->sum('jumlah_revenue');
        $total_cust = DataAffiliate::where('id_user', $id_user)->where('status', '!=', 2)->sum('jumlah_customer');
        $total_coms = DataAffiliate::where('id_user', $id_user)->sum('jumlah_komisi');
        $total_uncoms = DataAffiliate::where('id_user', $id_user)->where('status', 1)->sum('jumlah_komisi');
        $total_coms_done = DataAffiliate::where('id_user', $id_user)->where('status', 0)->sum('jumlah_komisi');

        $ret['total_rev'] = $total_rev;
        $ret['total_cust'] = $total_cust;
        $ret['total_coms'] = $total_coms;
        $ret['total_uncoms'] = $total_uncoms;
        $ret['total_coms_done'] = $total_coms_done;

        $now = Carbon::now();

        $bulanIni = DataAffiliate::where('id_user', $id_user)
            ->where('status', 1)
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('jumlah_komisi');

        $bulanSebelumnya = DataAffiliate::where('id_user', $id_user)
            ->where('status', 1)
            ->whereYear('created_at', $now->copy()->subMonth()->year)
            ->whereMonth('created_at', $now->copy()->subMonth()->month)
            ->sum('jumlah_komisi');

        $komisi_perbulan = [
            (float) $bulanSebelumnya,
            (float) $bulanIni
        ];
        
        $ret['komisi_perbulan'] = $komisi_perbulan;
        $ret['selisih_komisi'] = $bulanIni-$bulanSebelumnya;

        $custBulanIni = DataAffiliate::where('id_user', $id_user)
            ->where('status', 1)
            ->whereBetween('created_at', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth()
            ])
            ->sum('jumlah_customer');

        $custBulanSebelumnya = DataAffiliate::where('id_user', $id_user)
            ->where('status', 1)
            ->whereBetween('created_at', [
                $now->copy()->subMonth()->startOfMonth(),
                $now->copy()->subMonth()->endOfMonth()
            ])
            ->sum('jumlah_customer');

        if ($custBulanSebelumnya > 0) {
            $persentaseLeads = (($custBulanIni - $custBulanSebelumnya) / $custBulanSebelumnya) * 100;
        } else {
            $persentaseLeads = $custBulanIni > 0 ? 100 : 0;
        }

        $ret['leads_bulan_ini'] = $custBulanIni;
        $ret['leads_bulan_sebelumnya'] = $custBulanSebelumnya;
        $ret['persentase_leads'] = $persentaseLeads;

        return view ('dashboard.index_member', $ret);
    }

    public function checkAffiliatorField(Request $request)
    {
        $id_user = Auth::user()->id;

        $check_affiliator = UserAffiliator::where('id_user', $id_user)->first();

        $field = $request->field;
        $value = trim($request->value);

        if (!in_array($field, ['username', 'no_hp'])) {
            return response()->json([
                'status' => false,
                'message' => 'Field tidak valid.'
            ], 422);
        }

        if ($value === '') {
            return response()->json([
                'status' => false,
                'message' => 'Data wajib diisi.'
            ], 422);
        }

        if ($field === 'username') {
            $query = UserAffiliator::where(
                'kode_affiliator',
                $value
            );

            if ($check_affiliator) {
                $query->where(
                    'id_user_affiliator',
                    '!=',
                    $check_affiliator->id_user_affiliator
                );
            }

            $data = $query->first();

            return response()->json([
                'status' => $data ? false : true,
                'message' => $data
                    ? 'Username sudah digunakan.'
                    : 'Username tersedia.',
                'debug' => [
                    'input' => $value,
                    'found' => $data ? true : false,
                    'data' => $data
                ]
            ]);
        }

        if ($field === 'no_hp') {
            $query = UserAffiliator::where(
                'no_hp',
                $value
            );

            // Jangan cek data milik user sendiri
            if ($check_affiliator) {
                $query->where(
                    'id_user_affiliator',
                    '!=',
                    $check_affiliator->id_user_affiliator
                );
            }

            $exists = $query->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Nomor handphone sudah terdaftar.'
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Nomor handphone tersedia.'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data tidak valid.'
        ], 422);
    }

    public function store_member(Request $request)
    {
        $id_user = Auth::user()->id;
        $email = Auth::user()->email;

        $check_affiliator = UserAffiliator::where('id_user', $id_user)->first();

        $rules = [
            'nama_affiliator' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100',
                Rule::unique('user_affiliator', 'kode_affiliator')
                    ->ignore(
                        $check_affiliator?->id_user_affiliator,
                        'id_user_affiliator'
                    ),
            ],
            'no_hp' => ['required', 'string', 'max:30',
                Rule::unique('user_affiliator', 'no_hp')
                    ->ignore(
                        $check_affiliator?->id_user_affiliator,
                        'id_user_affiliator'
                    ),
            ],
            'no_rekening' => ['required', 'string', 'max:100'],
            'nama_bank' => ['required', 'string', 'max:100'],
        ];

        $messages = [
            'nama_affiliator.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'no_hp.required' => 'Nomor handphone wajib diisi.',
            'no_hp.unique' => 'Nomor handphone sudah terdaftar.',
            'no_rekening.required' => 'Nomor rekening wajib diisi.',
            'nama_bank.required' => 'Nama bank wajib diisi.',
        ];

        $validated = $request->validate($rules, $messages);

        $save = [
            'id_user' => $id_user,
            'email' => $email,
            'nama_affiliator' => $validated['nama_affiliator'],
            'kode_affiliator' => $validated['username'],
            'no_hp' => $validated['no_hp'],
            'no_rekening' => $validated['no_rekening'],
            'nama_bank' => $validated['nama_bank'],
            'nama_rekening' => $validated['nama_affiliator'],
        ];

        if ($check_affiliator) {
            UserAffiliator::where('id_user_affiliator', $check_affiliator->id_user_affiliator)->update($save);
        } else {
            UserAffiliator::create($save);
            User::where('id', $id_user)->update(['username' => $validated['username'], 'account_type' => 3]);
        }

        return response()->json([
            'status' => true,
            'title' => 'Berhasil!',
            'message' => 'Data affiliator berhasil disimpan.'
        ]);
    }

    public function claim_komisi(Request $request)
    {
        $validated = $request->validate([
            'nama_bank' => [
                'required',
                'string',
                'max:100',
            ],
            'no_rekening' => [
                'required',
                'string',
                'max:50',
            ],
            'nama_rekening' => [
                'required',
                'string',
                'max:150',
            ],
        ], [
            'nama_bank.required' => 'Nama bank wajib diisi.',
            'nama_bank.max' => 'Nama bank maksimal 100 karakter.',

            'no_rekening.required' => 'Nomor rekening wajib diisi.',
            'no_rekening.max' => 'Nomor rekening maksimal 50 karakter.',

            'nama_rekening.required' => 'Nama rekening wajib diisi.',
            'nama_rekening.max' => 'Nama rekening maksimal 150 karakter.',
        ]);

        try {
            $user = Auth::user();

            /*
            * Sesuaikan field komisi dengan struktur database Anda.
            * Misalnya saldo komisi disimpan di kolom `komisi`.
            */
            $jumlahKomisi = $request->input('jumlah_komisi');

            // Opsional: cek apakah masih ada klaim yang sedang diproses
            $claimPending = PaymentKomisiAffiliate::where('id_user', $user->id)
                ->where('status', 0)
                ->exists();

            if ($claimPending) {
                return response()->json([
                    'message' => 'Anda masih memiliki pengajuan klaim yang sedang diproses.'
                ], 400);
            }

            $claim = PaymentKomisiAffiliate::create([
                'id_user'        => $user->id,
                'nama_bank'      => $validated['nama_bank'],
                'no_rekening'    => $validated['no_rekening'],
                'nama_lengkap'   => $validated['nama_rekening'],
                'jumlah_komisi'  => $jumlahKomisi,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan klaim komisi berhasil dikirim.',
                'data' => $claim
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengajukan klaim komisi.'
            ], 500);
        }
    }

    public function user_settings(Request $request)
    {
        $id_user = Auth::id();
        $ret['account_type'] = Auth::user()->account_type;
        $ret['user_affiliator'] = UserAffiliator::where('id_user', $id_user)->first();

        return view('dashboard.user_settings', $ret);
    }

    public function update_user_settings(Request $request)
    {
        $id_user = Auth::id();

        $request->validate([
            'nama_affiliator' => 'required|string|max:255',
            'kode_affiliator' => 'required|string|max:100',
            'no_hp'           => 'nullable|string|max:50',
            'nama_bank'       => 'nullable|string|max:100',
            'no_rekening'     => 'nullable|string|max:100',
            'img_affiliator'  => 'nullable|image|mimes:jpg,jpeg,png|max:800',
        ]);

        $userAffiliator = UserAffiliator::where('id_user', $id_user)->firstOrFail();

        $userAffiliator->nama_affiliator = $request->nama_affiliator;
        $userAffiliator->kode_affiliator = $request->kode_affiliator;
        $userAffiliator->no_hp = $request->no_hp;
        $userAffiliator->nama_bank = $request->nama_bank;
        $userAffiliator->no_rekening = $request->no_rekening;

        if ($request->hasFile('img_affiliator')) {
            $file = $request->file('img_affiliator');
            $filename = 'member_' . $id_user . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs(
                'member',
                $filename,
                'public'
            );

            // Hapus foto lama jika ada
            if (
                $userAffiliator->img_affiliator &&
                Storage::disk('public')->exists($userAffiliator->img_affiliator)
            ) {
                Storage::disk('public')->delete($userAffiliator->img_affiliator);
            }

            $userAffiliator->img_affiliator = $path;
        }

        $userAffiliator->save();

        return redirect()
            ->route('user.settings')
            ->with('success', 'Profile berhasil diperbarui.');
    }

    public function checkCurrentPassword(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required|string',
        ]);

        $user = Auth::user();
        if (Hash::check($request->currentPassword, $user->password)) {
            return response()->json([
                'success' => true,
                'message' => 'Password saat ini benar.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Password saat ini salah.'
        ], 422);
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        // Jika user sudah mempunyai password
        if (!empty($user->password)) {
            $request->validate([
                'currentPassword' => 'required|string',
                'newPassword' => 'required|string|min:8',
                'confirmPassword' => 'required|string|same:newPassword',
            ]);

            if (!Hash::check($request->currentPassword, $user->password)) {
                return redirect()
                    ->back()
                    ->with('error', 'Password saat ini salah.');
            }
        } else {
            // Jika password masih NULL, tidak perlu password lama
            $request->validate([
                'newPassword' => 'required|string|min:8',
                'confirmPassword' => 'required|string|same:newPassword',
            ]);
        }

        // Simpan password baru
        $user->password = Hash::make($request->newPassword);
        $user->save();

        return redirect()
            ->route('user.settings')
            ->with('success', 'Password berhasil diubah.');
    }

}
