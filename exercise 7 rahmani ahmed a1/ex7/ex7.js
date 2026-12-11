/* Exercise 7 - AJAX use case: automatic saving of attendance (jQuery) */
$(function () {
  const $tbody = $("#attendance tbody");

  // Event delegation: also works for rows added dynamically later
  $tbody.on("change", ".present, .participated", function () {
    const $row = $(this).closest("tr");
    const $status = $row.find(".save-status");

    // Rule: an absent student cannot have participated
    if (!$row.find(".present").is(":checked")) {
      $row.find(".participated").prop("checked", false);
    }

    $status.removeClass("ok ko").text("Saving...");

    $.ajax({
      url: "save_attendance.php",
      method: "POST",
      dataType: "json",
      data: {
        session_id: $("#attendance").data("session"),
        student_id: $row.data("id"),
        present: $row.find(".present").is(":checked") ? 1 : 0,
        participated: $row.find(".participated").is(":checked") ? 1 : 0
      }
    })
    .done(function (res) {
      if (res.success) $status.addClass("ok").text("Saved ✓");
      else $status.addClass("ko").text("Error");
    })
    .fail(function () {
      $status.addClass("ko").text("Server unreachable");
    });
  });
});
