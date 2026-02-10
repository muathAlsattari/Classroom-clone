import './bootstrap';

// import Alpine from 'alpinejs';

// window.Alpine = Alpine;

// Alpine.start();

Echo.private('classroom.' + classroomId)
    .listen('.classwork-created', function (e) {
        document.getElementById("accordionFlushExample").innerHTML += `<div class="accordion-item">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed rounded border m-2" type="button"
            data-bs-toggle="collapse" data-bs-target="#flush-collapse${e.classwork.id}"
            aria-expanded="false" aria-controls="flush-collapse${e.classwork.id}">
            ${e.classwork.title}
        </button>
    </h2>
    <div id="flush-collapse${e.classwork.id}" class="accordion-collapse collapse"
        data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">
            <div class="d-flex justify-content-between">
                <div> ${e.classwork.description}</div>
                <div>
                    @can('update', ['App\\Models\Classwork', $classworkk])
                    <a class="btn btn-dark btn-sm"
                        href="{{ route('classrooms.classworks.edit', [$classworkk->classroom_id, $classworkk->id]) }}">Edit</a>
                    @endcan
                    <a class="btn btn-success btn-sm"
                        href="{{ route('classrooms.classworks.show', [$classworkk->classroom_id, $classworkk->id]) }}">View</a>
                </div>
            </div>
        </div>
    </div>
</div>`;
        // You can add code here to update the UI dynamically
    });

Echo.private('App.Models.User.' + userId)
    .notification(function (event) {
        alert('New classwork added: ' + event.body);

    });




