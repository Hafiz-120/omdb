@include('template.header')

      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Movies</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="#">Movies</a></div>
              <div class="breadcrumb-item">Al movies</div>
            </div>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                      <div class="card-header">
                    <h4>All Movies</h4>
                    <div class="card-header-form">
                      <form>
                        <div class="input-group">
                          <input type="text" class="form-control" placeholder="Search">
                          <div class="input-group-btn">
                            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-striped table-md">
                        <thead>
                        <tr>

                          <th>Poster</th>
                          <th>Title</th>
                          <th>Year</th>
                          <th>Tipe</th>
                          <th>Action</th>

                        </tr>
                        </thead>
                        <tbody id="movie-container">
                                                    <tr id="empty-row">
                                                        <td colspan="5" class="text-center py-5">
                                                            <i class="fas fa-search fa-3x text-muted mb-3 d-block"></i>
                                                            <span class="text-muted">
                                                                Enter a keyword to search movies.
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tbody>

                      </table>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
@include('template.footer')
