<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\Formulairebar;
use App\Models\Mensuel;
use App\Models\Notification;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->get();

        return view('notifications.index', compact('notifications'));
    }

    public function create()
    {
        //
    }

    public function store(StoreNotificationRequest $request)
    {
        Notification::create([
            'user_id' => Auth::id(),
            'compagnie_id' => Auth::user()->compagnie_id,
            'data' => json_encode([
                'message' => $request->input('message'),
            ]),
            'read_at' => null,
        ]);

        return redirect()->back()->with('success', 'Notification envoyee avec succes.');
    }

    public function show($id)
    {
        $notification = Notification::find($id);

        if (!$notification) {
            return redirect()->back()->with('error', 'Notification non trouvee.');
        }

        return view('notifications.show', compact('notification'));
    }

    public function edit(Notification $notification)
    {
        //
    }

    public function update(UpdateNotificationRequest $request, Notification $notification)
    {
        //
    }

    public function destroy(Notification $notification)
    {
        //
    }

    public function markAsRead($id)
    {
        $notification = Notification::find($id);

        if (!$notification) {
            return redirect()->back()->with('error', 'Notification non trouvee.');
        }

        $notification->update(['read_at' => now()]);

        return redirect()->back()->with('success', 'Notification marquee comme lue.');
    }

    public function validateFormAndNotify($formulaireId)
    {
        $formulaire = Mensuel::findOrFail($formulaireId);

        if (!$formulaire->estRenseigne) {
            return redirect()->route('notifications.index')->with('error', 'Le formulaire n\'est pas renseigne.');
        }

        $existingNotification = Notification::where('mensuels_id', $formulaire->id)->first();

        if ($existingNotification) {
            return redirect()->route('notifications.index')->with('error', 'Notification deja envoyee pour ce formulaire.');
        }

        $compagnieName = Auth::user()?->compagnie?->denomination ?? 'Aucune compagnie';

        Notification::create([
            'user_id' => Auth::id(),
            'compagnie_id' => Auth::user()->compagnie_id,
            'mensuels_id' => $formulaire->id,
            'data' => json_encode([
                'message' => 'Les informations du mois ' . $formulaire->mois . ' pour la compagnie ' . $compagnieName . ' ont ete renseignees avec succes.',
            ]),
            'read_at' => null,
        ]);

        return redirect()->route('notifications.index')->with('success', 'Formulaire valide et notification envoyee avec succes.');
    }

    public function validateFormAndNotifyb($formulaireId)
    {
        $formulaire = Formulairebar::findOrFail($formulaireId);

        if (!$formulaire->estRenseigne) {
            return redirect()->route('notifications.index')->with('error', 'Le formulaire n\'est pas renseigne.');
        }

        $existingNotification = Notification::where('formulairebars_id', $formulaire->id)->first();

        if ($existingNotification) {
            return redirect()->route('notifications.index')->with('error', 'Notification deja envoyee pour ce formulaire.');
        }

        $compagnieName = Auth::user()?->compagnie?->denomination ?? 'Aucune compagnie';

        Notification::create([
            'user_id' => Auth::id(),
            'compagnie_id' => Auth::user()->compagnie_id,
            'formulairebars_id' => $formulaire->id,
            'data' => json_encode([
                'message' => 'Les informations du trimestre ' . $formulaire->trimestre . ' pour la compagnie ' . $compagnieName . ' ont ete renseignees avec succes.',
            ]),
            'read_at' => null,
        ]);

        return redirect()->route('notifications.index')->with('success', 'Formulaire valide et notification envoyee avec succes.');
    }
}
