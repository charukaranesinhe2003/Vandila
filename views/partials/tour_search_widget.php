<section class="tours-search-section">
    <div class="tours-search-card">
        <form id="topSearchForm" class="tours-search-form" action="tours.php" method="GET">
            <div class="form-group">
                <label for="tour-search-destination"><i class="fas fa-location-dot"></i> Where to?</label>
                <select id="tour-search-destination" name="destination">
                    <option value="">All Destinations</option>
                    <?php foreach (($destinationOptions ?? []) as $dest): ?>
                        <option value="<?= htmlspecialchars($dest) ?>" <?= (isset($_GET['destination']) && $_GET['destination'] === $dest) ? 'selected' : '' ?>><?= htmlspecialchars($dest) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="tour-search-checkin"><i class="far fa-calendar"></i> Check In</label>
                <input type="date" id="tour-search-checkin" name="check_in" value="<?php echo htmlspecialchars($_GET['check_in'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="tour-search-checkout"><i class="far fa-calendar-check"></i> Check Out</label>
                <input type="date" id="tour-search-checkout" name="check_out" value="<?php echo htmlspecialchars($_GET['check_out'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="tour-search-travelers"><i class="fas fa-users"></i> Travelers</label>
                <select id="tour-search-travelers" name="travelers">
                    <option value="2">2 Adults, 0 Children</option>
                    <option value="1">1 Adult</option>
                    <option value="3">3 Travelers</option>
                    <option value="4">4 Travelers</option>
                    <option value="5">5+ Travelers</option>
                </select>
            </div>
            <input type="hidden" name="q" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
            <input type="hidden" name="type" value="<?php echo htmlspecialchars($_GET['type'] ?? ''); ?>">
            <input type="hidden" name="duration" value="<?php echo htmlspecialchars($_GET['duration'] ?? ''); ?>">
            <button type="submit" class="tours-search-btn">Search Tours <i class="fas fa-magnifying-glass"></i></button>
        </form>
    </div>
</section>
