<form action="booking.php" method="post">
                                    <div class="mb-3">
                                        <label class="form-label">Name *</label>
                                        <input type="text" id="name" name="name" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email *</label>
                                        <input type="email" id="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone *</label>
                                        <input type="tel" name="phone" id="phone" class="form-control" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" title="Please put valid phone number"  required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Message</label>
                                        <textarea class="form-control" rows="3" name="msg" id="msg"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg search-btn ms-0 w-100 fs-14">Submit</button>
                                </form>