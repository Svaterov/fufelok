public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->decimal('price', 10, 2);
        $table->enum('type', ['car', 'motorcycle']);
        $table->string('brand');
        $table->string('model');
        $table->integer('year');
        $table->string('image')->nullable();
        $table->timestamps();
    });
}