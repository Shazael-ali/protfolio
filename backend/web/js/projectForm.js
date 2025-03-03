
$(document).ready(() => {
	$(".btn-delete-project").click(function () {
        $(this).prop("disabled", true)
        //get data form data-project-image-id to get the id
		let projectImageId = $(this).data("projectImageId")
		$.post("delete-project-image", { id: projectImageId })
			.done( ()  => {
				$("#project-form__image-container-" + projectImageId).remove()
			})
			.fail( () =>{
				$(".btn-delete-project").prop("disabled", false)
				$("#project-form__image-error-message-" + projectImageId).text(
					"Failed to delete image",
				)
			})
	})
})
