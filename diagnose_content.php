<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosis - Smart Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef5ff 0%, #dbe9ff 100%); }
        .symptom-item { margin: 15px 0; padding: 15px; border-radius: 12px; background: #f8fbff; border: 1px solid rgba(11,61,145,0.12); }
        .card { border-radius: 24px; box-shadow: 0 10px 30px rgba(11,61,145,0.1); }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-5">
                    <h2 class="text-center mb-4"><i class="fas fa-notes-medical text-primary me-2"></i>Tell us your symptoms</h2>
                    <form id="symptomForm" method="POST" action="diagnose.php">
                        <div id="symptomsList">
                            <div class="symptom-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="symptoms[]" value="fever" id="fever">
                                    <label class="form-check-label fw-bold" for="fever"><i class="fas fa-thermometer-half text-warning"></i> Fever</label>
                                </div>
                            </div>
                            <div class="symptom-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="symptoms[]" value="cough" id="cough">
                                    <label class="form-check-label fw-bold" for="cough"><i class="fas fa-lungs text-danger"></i> Cough</label>
                                </div>
                            </div>
                            <div class="symptom-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="symptoms[]" value="headache" id="headache">
                                    <label class="form-check-label fw-bold" for="headache"><i class="fas fa-head-side-cough-slash text-secondary"></i> Headache</label>
                                </div>
                            </div>
                            <div class="symptom-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="symptoms[]" value="fatigue" id="fatigue">
                                    <label class="form-check-label fw-bold" for="fatigue"><i class="fas fa-bed text-muted"></i> Fatigue</label>
                                </div>
                            </div>
                            <div class="symptom-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="symptoms[]" value="sore_throat" id="sore_throat">
                                    <label class="form-check-label fw-bold" for="sore_throat"><i class="fas fa-microphone-slash text-info"></i> Sore Throat</label>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-diagnoses me-2"></i>Analyze Symptoms</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>