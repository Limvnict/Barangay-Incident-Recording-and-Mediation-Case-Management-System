public function show(Incident $incident)
{
    $others = Incident::where('respondent_name', $incident->respondent_name)
        ->where('id', '!=', $incident->id)
        ->count();

    if ($incident->request_type === 'blotter_only') {
        return view('official.cases.blotter-only', compact('incident', 'others'));
    }

    return view('official.cases.show', compact('incident', 'others'));
}