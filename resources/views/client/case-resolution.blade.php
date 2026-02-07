@extends('client.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <!-- Summary Section -->
            <div class="col-sm-12 col-md-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4 border border-dark position-relative overflow-hidden">
                    <div class="position-absolute top-0 end-0 p-4 opacity-10">
                        <i class="fa fa-handshake fa-9x"></i>
                    </div>
                    <div class="position-relative">
                        <h3 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Case Resolution & Settlements</h3>
                        <p class="text-muted col-lg-8" style="line-height: 1.8;">
                            Our primary goal is to resolve legal disputes efficiently and effectively. Whether through high-stakes litigation, strategic mediation, or favorable settlements, we ensure your interests are protected at every stage. Review your recent resolutions and upcoming settlement hearings below.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Resolution Timeline -->
            <div class="col-sm-12 col-md-6 text-center">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <h5 class="text-white mb-4 border-bottom border-dark pb-3">Resolution Trend</h5>
                    <div class="p-3">
                         <!-- Placeholder for Chart or Stat -->
                         <div class="display-1 text-primary fw-bold">85%</div>
                         <div class="text-muted text-uppercase small mt-2">Mediation Success Rate</div>
                         <div class="progress mt-4 bg-dark" style="height: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 85%;"></div>
                         </div>
                    </div>
                </div>
            </div>

            <!-- Resolution Status -->
            <div class="col-sm-12 col-md-6">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <h5 class="text-white mb-4 border-bottom border-dark pb-3">Quick Forms</h5>
                    <div class="list-group list-group-flush bg-transparent">
                        <a href="#" class="list-group-item list-group-item-action bg-transparent text-muted border-dark py-3">
                             <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 text-white">Settlement Agreement Template</h6>
                                <i class="fa fa-download text-primary"></i>
                             </div>
                             <small>Standardized release of liability and terms.</small>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action bg-transparent text-muted border-dark py-3">
                             <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 text-white">Mediation Initial Form</h6>
                                <i class="fa fa-file-alt text-primary"></i>
                             </div>
                             <small>Required documentation for pre-trial mediation.</small>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action bg-transparent text-muted border-dark py-3">
                             <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 text-white">Release of Claims</h6>
                                <i class="fa fa-signature text-primary"></i>
                             </div>
                             <small>Final sign-off for resolved cases.</small>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Resolutions -->
            <div class="col-12">
                <div class="bg-secondary rounded p-4 border border-dark">
                    <h5 class="text-white mb-4">Recent Resolutions</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="bg-dark p-3 rounded border border-secondary">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-success">SETTLED</span>
                                    <small class="text-muted">DEC 2025</small>
                                </div>
                                <h6 class="text-white">Tech Park Land Dispute</h6>
                                <small class="text-primary fw-bold">$2.4M Recovery</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-dark p-3 rounded border border-secondary">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-info">WON</span>
                                    <small class="text-muted">NOV 2025</small>
                                </div>
                                <h6 class="text-white">Zion Corp Merger</h6>
                                <small class="text-primary fw-bold">Full Approval</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-dark p-3 rounded border border-secondary">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-secondary">WITHDRAWN</span>
                                    <small class="text-muted">OCT 2025</small>
                                </div>
                                <h6 class="text-white">Hanson vs. Global</h6>
                                <small class="text-primary fw-bold">Mutual Withdrawal</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resolution Milestones -->
            <div class="col-sm-12 col-md-12 col-xl-8">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <h5 class="text-white mb-4">Standard Resolution Timeline</h5>
                    <div class="ms-4">
                        <div class="d-flex align-items-center mb-4 position-relative">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-dark fw-bold" style="width: 30px; height: 30px; z-index: 1;">1</div>
                            <div class="ms-3">
                                <h6 class="text-white mb-0">Initial Fact-Finding</h6>
                                <small class="text-muted">Evidence collection and witness statements (Weeks 1-4)</small>
                            </div>
                            <div class="position-absolute h-100" style="width: 2px; background: #2d323e; left: 14px; top: 30px;"></div>
                        </div>
                        <div class="d-flex align-items-center mb-4 position-relative">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-dark fw-bold" style="width: 30px; height: 30px; z-index: 1;">2</div>
                            <div class="ms-3">
                                <h6 class="text-white mb-0">Negotiation Strategy</h6>
                                <small class="text-muted">Drafting settlement demands and opening dialogues (Weeks 5-8)</small>
                            </div>
                            <div class="position-absolute h-100" style="width: 2px; background: #2d323e; left: 14px; top: 30px;"></div>
                        </div>
                        <div class="d-flex align-items-center mb-0">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-dark fw-bold" style="width: 30px; height: 30px; z-index: 1;"><i class="fa fa-check"></i></div>
                            <div class="ms-3">
                                <h6 class="text-white mb-0">Final Agreement</h6>
                                <small class="text-muted">MOU signing and fund distribution (Final Month)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="col-sm-12 col-md-12 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <h5 class="text-white mb-4">Settlement FAQ</h5>
                    <div class="accordion accordion-flush bg-transparent" id="faqAccordion">
                        <div class="accordion-item bg-transparent border-dark">
                            <h2 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button collapsed bg-transparent text-white px-0" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne">
                                    How long do settlements take?
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted px-0 small">Roughly 3-6 months depending on the complexity of evidence and cooperation of the opposing party.</div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent border-dark">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed bg-transparent text-white px-0" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo">
                                    Is mediation mandatory?
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted px-0 small">In many civil districts, the court requires at least one mediation session before a trial date is set.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
