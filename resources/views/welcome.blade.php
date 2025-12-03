
  <x-layout>
      <p>Bienvenue sur le site du Cours ESGI - Laravel acceuil</p>
    <div class = "mt-4 w-full"
      x-data="{
        open : false,
      }"
    >
      <button type ="button" class="btn-primary w-full rounded-2xl" x-on:click="open = !open">
      titre du truc la </button>

      <div x-show="open"x-collapse>
        <div class="p-3">contenue du truc la </div>


    </div>
    <flux:input label="Username" description="This will be publicly displayed." />
</x-layout>