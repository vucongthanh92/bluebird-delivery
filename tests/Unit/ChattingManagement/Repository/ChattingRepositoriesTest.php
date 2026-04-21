<?php

namespace Tests\Unit\ChattingManagement\Repository;

use Tests\TestCase;
use Modules\ChattingManagement\Entities\ChannelConversation;
use Modules\ChattingManagement\Entities\ChannelList;
use Modules\ChattingManagement\Entities\ChannelUser;
use Modules\ChattingManagement\Entities\ConversationFile;
use Modules\ChattingManagement\Repository\Eloquent\ChannelConversationRepository;
use Modules\ChattingManagement\Repository\Eloquent\ChannelListRepository;
use Modules\ChattingManagement\Repository\Eloquent\ChannelUserRepository;
use Modules\ChattingManagement\Repository\Eloquent\ConversationFileRepository;

class ChattingRepositoriesTest extends TestCase
{
    public function test_channel_conversation_repository_constructs(): void
    {
        $repo = new ChannelConversationRepository(new ChannelConversation());
        $this->assertInstanceOf(ChannelConversationRepository::class, $repo);
    }

    public function test_channel_list_repository_constructs(): void
    {
        $repo = new ChannelListRepository(new ChannelList());
        $this->assertInstanceOf(ChannelListRepository::class, $repo);
    }

    public function test_channel_user_repository_constructs(): void
    {
        $repo = new ChannelUserRepository(new ChannelUser());
        $this->assertInstanceOf(ChannelUserRepository::class, $repo);
    }

    public function test_conversation_file_repository_constructs(): void
    {
        $repo = new ConversationFileRepository(new ConversationFile());
        $this->assertInstanceOf(ConversationFileRepository::class, $repo);
    }
}
