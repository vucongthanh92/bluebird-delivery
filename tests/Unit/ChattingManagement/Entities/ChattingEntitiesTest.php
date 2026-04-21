<?php

namespace Tests\Unit\ChattingManagement\Entities;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\ChattingManagement\Entities\ChannelConversation;
use Modules\ChattingManagement\Entities\ChannelList;
use Modules\ChattingManagement\Entities\ChannelUser;
use Modules\ChattingManagement\Entities\ConversationFile;
use Tests\TestCase;

class ChattingEntitiesTest extends TestCase
{
    public function test_channel_conversation_fillable_and_casts(): void
    {
        $model = new ChannelConversation();

        $this->assertSame([
            'channel_id',
            'user_id',
            'message',
            'is_read',
            'deleted_at',
            'created_at',
            'updated_at',
        ], $model->getFillable());

        $model->is_read = 1;
        $this->assertIsBool($model->is_read);
        $this->assertTrue($model->is_read);
    }

    public function test_channel_conversation_relations(): void
    {
        $model = new ChannelConversation();

        $this->assertInstanceOf(HasMany::class, $model->conversation_files());
        $this->assertInstanceOf(BelongsTo::class, $model->user());
        $this->assertInstanceOf(BelongsTo::class, $model->channel());
        $this->assertInstanceOf(MorphTo::class, $model->convable());
    }

    public function test_channel_list_fillable_traits_and_relations(): void
    {
        $model = new ChannelList();

        $this->assertSame([
            'created_at',
            'channelable_id',
        ], $model->getFillable());

        $this->assertContains(HasUuid::class, class_uses(ChannelList::class));

        $this->assertInstanceOf(MorphTo::class, $model->channelable());
        $this->assertInstanceOf(HasMany::class, $model->channel_users());
        $this->assertInstanceOf(HasMany::class, $model->channel_conversations());
        $this->assertInstanceOf(HasOne::class, $model->last_channel_conversations());
    }

    public function test_channel_user_fillable_casts_traits_and_relation(): void
    {
        $model = new ChannelUser();

        $this->assertSame([
            'channel_id',
            'user_id',
            'is_read',
            'deleted_at',
            'created_at',
            'updated_at',
        ], $model->getFillable());

        $this->assertContains(SoftDeletes::class, class_uses(ChannelUser::class));

        $model->is_read = 1;
        $this->assertIsBool($model->is_read);
        $this->assertInstanceOf(BelongsTo::class, $model->user());
    }

    public function test_conversation_file_fillable(): void
    {
        $model = new ConversationFile();

        $this->assertSame([
            'conversation_id',
            'file_name',
            'file_type',
            'deleted_at',
            'created_at',
            'updated_at',
        ], $model->getFillable());
    }
}

