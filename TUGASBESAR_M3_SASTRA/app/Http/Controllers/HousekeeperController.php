<?php

namespace App\Http\Controllers;

use App\Models\Housekeeper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HousekeeperController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $task = $request->query('task');
        $status = $request->query('status');

        $housekeepers = Housekeeper::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('assigned_area', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(in_array($task, Housekeeper::TASKS, true), fn (Builder $query) => $query->where('task', $task))
            ->when(in_array($status, Housekeeper::STATUSES, true), fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('housekeepers.index', [
            'housekeepers' => $housekeepers,
            'tasks' => Housekeeper::TASKS,
            'shifts' => Housekeeper::SHIFTS,
            'statuses' => Housekeeper::STATUSES,
            'search' => $search,
            'selectedTask' => $task,
            'selectedStatus' => $status,
            'totalHousekeepers' => Housekeeper::query()->count(),
            'activeCount' => Housekeeper::query()->where('status', 'Aktif')->count(),
            'totalAreas' => Housekeeper::query()->distinct()->count('assigned_area'),
            'unavailableCount' => Housekeeper::query()->whereIn('status', ['Cuti', 'Nonaktif'])->count(),
        ]);
    }

    public function create(): View
    {
        return view('housekeepers.form', [
            'housekeeper' => new Housekeeper,
            'tasks' => Housekeeper::TASKS,
            'shifts' => Housekeeper::SHIFTS,
            'statuses' => Housekeeper::STATUSES,
            'pageTitle' => 'Tambah housekeeper',
            'submitLabel' => 'Simpan housekeeper',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $housekeeper = Housekeeper::create($this->validatedData($request));

        return redirect()->route('housekeepers.show', $housekeeper)->with('success', 'Data housekeeper berhasil ditambahkan.');
    }

    public function show(Housekeeper $housekeeper): View
    {
        return view('housekeepers.show', compact('housekeeper'));
    }

    public function edit(Housekeeper $housekeeper): View
    {
        return view('housekeepers.form', [
            'housekeeper' => $housekeeper,
            'tasks' => Housekeeper::TASKS,
            'shifts' => Housekeeper::SHIFTS,
            'statuses' => Housekeeper::STATUSES,
            'pageTitle' => 'Ubah housekeeper',
            'submitLabel' => 'Simpan perubahan',
        ]);
    }

    public function update(Request $request, Housekeeper $housekeeper): RedirectResponse
    {
        $housekeeper->update($this->validatedData($request));

        return redirect()->route('housekeepers.show', $housekeeper)->with('success', 'Perubahan data housekeeper berhasil disimpan.');
    }

    public function destroy(Housekeeper $housekeeper): RedirectResponse
    {
        $housekeeper->delete();

        return redirect()->route('housekeepers.index')->with('success', 'Data housekeeper berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'task' => ['required', 'in:'.implode(',', Housekeeper::TASKS)],
            'assigned_area' => ['required', 'string', 'max:120'],
            'shift' => ['required', 'in:'.implode(',', Housekeeper::SHIFTS)],
            'phone' => ['required', 'string', 'max:25'],
            'status' => ['required', 'in:'.implode(',', Housekeeper::STATUSES)],
            'joined_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}