                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteModal<?php echo$row['enrolled_student_id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo$row['enrolled_student_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel<?php echo$row['enrolled_student_id']; ?>">Confirmation: Do you really want to delete the strand, <?php echo htmlspecialchars($row["first_name"] . " " . $row["middle_name"] . " " . $row["last_name"] . " " . $row["extension_name"]); ?>?</h5>
                                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                                            </div>
                                            <div class="modal-footer d-flex justify-content-center">
                                                <form method="post">
                                                    <input type="hidden" name="delete_strand" value="<?php echo$row['enrolled_student_id']; ?>">
                                                    <button type="submit" class="btn btn-danger">Yes</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>