<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>Technical Exam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
	<div class="row justify-content-center mb-4">
		<div class="col-12 col-md-5">
			<div class="card shadow-sm">
				<div class="card-body">
					<h4 class="card-title text-center mb-4">
						Shortest Word Finder
					</h4>
					<form 
						class="ajaxForm" 
						data-url="{{ route('shortest-word') }}"
					>
							@csrf
							<input 
								type="text" 
								name="text" 
								class="form-control mb-3" 
								placeholder="Enter your Word"
							>
							<button 
								type="submit" 
								class="btn btn-primary w-100"
							>
								Submit
							</button>
					</form>
					<div class="ajaxResult alert alert-info mt-4 d-none"></div>
				</div>
			</div>
		</div>
	</div>

	<div class="row justify-content-center">
		<div class="col-12 col-md-5">
			<div class="card shadow-sm">
				<div class="card-body">
					<h4 class="card-title text-center mb-2">
						Count the Islands
					</h4>
					<p class="text-muted small text-start mb-1">
							Enter the grid as rows of 0 and 1 separated by spaces.
					</p>
					<form 
						class="ajaxForm" 
						data-url="{{ route('count-islands') }}"
					>
						@csrf
						<textarea 
							name="grid" 
							class="form-control 
							mb-2" 
							rows="5" 
							placeholder="Enter grid here"
						></textarea>
						<button 
							type="submit" 
							class="btn btn-success w-100"
						>
							Submit
						</button>
					</form>
					<div class="ajaxResult alert alert-info mt-4 d-none"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$(function() {
	$('.ajaxForm').submit(function(e) {
		e.preventDefault();

		let form = $(this);
		let resultDiv = form.next('.ajaxResult');
		let formData = form.serialize();

		resultDiv.removeClass('d-none').html('Calculating...');

		$.post(form.data('url'), formData)
			.done(function(response) {
					resultDiv.html('<strong>Result:</strong> ' + response.result);
			})
			.fail(function(xhr) {
					resultDiv.html('<strong>Error:</strong> ' + xhr.responseText);
			});
  });
	$('textarea[name="grid"]').on('input', function() {
        this.value = this.value.replace(/[^01\s]/g, '');
  });
});
</script>
</body>
</html>
