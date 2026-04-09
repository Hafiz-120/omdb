@include('template.header')

      <!-- Main Content -->
     <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>My Favorites</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ url('/dashboard') }}">Dashboard</a></div>
                    <div class="breadcrumb-item">Favorites</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Favorite Movies</h4>
                            </div>
                            <div class="card-body">
                                <div id="favorites-content">
                                    <div class="text-center py-5">
                                        <i class="fas fa-heart-broken fa-3x text-muted mb-3 d-block"></i>
                                        <h5 class="text-muted">No favorites yet</h5>
                                        <p class="text-muted">Start adding movies to your favorites list!</p>
                                        <a href="{{ url('movies') }}" class="btn btn-primary mt-2">
                                            <i class="fas fa-search"></i> Search Movies
                                        </a>
                                         </div>
                                         </div>
                                        </div>
                                       </div>
                                      </div>
                                   </div>
                                 </div>
                          </section>
                        </div>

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
